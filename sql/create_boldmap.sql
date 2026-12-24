-- ============================================================================
-- Summary table for map tiles (api_tile.php)
-- ============================================================================
-- Many barcodes share the same few localities, so counting barcodes for each
-- taxon at each place gives a much smaller table than boldvector. That means we
-- can draw every point on the map, no matter how many barcodes there are.
--
-- x and y are Web Mercator positions on a grid of 2^21 x 2^21 cells. That is 2
-- pixel cells at zoom 14, the deepest zoom that has data tiles. For zoom z use
-- x >> (14 - z), so one table does for all zoom levels.
--
-- taxon is a name from lineage_arr (e.g., "o__Lepidoptera"), or '' for all taxa.
-- Species and subspecies are left out, they have few enough barcodes that
-- api_tile.php can query boldvector directly.
--
-- HOW TO RUN (as the table owner, the app role is read-only). Run it again each
-- time a new BOLD release is loaded. The map keeps working while it runs.
--   psql -U postgres -d postgres -f sql/create_boldmap.sql
-- or paste into a client such as Postico: run BEGIN to COMMIT first, then the
-- VACUUM on its own (it can't run inside a transaction), then the final SELECT.
-- If anything fails before COMMIT, run ROLLBACK and nothing will have changed.
-- ============================================================================

BEGIN;

SET LOCAL work_mem = '128MB';

DROP TABLE IF EXISTS boldmap_new;

CREATE TABLE boldmap_new AS
WITH points AS (
	SELECT
		floor((ST_X(coord) + 180) / 360 * 2097152)::int AS x,
		floor((1 - ln(tan(radians(ST_Y(coord))) + 1 / cos(radians(ST_Y(coord)))) / pi()) / 2 * 2097152)::int AS y,
		lineage_arr,
		count(*) AS n
	FROM boldvector
	WHERE ST_X(coord) BETWEEN -180 AND 180
	AND ST_Y(coord) BETWEEN -85.05 AND 85.05 -- limits of Web Mercator
	GROUP BY 1, 2, 3
)
SELECT taxon, x, y, sum(n)::int AS n
FROM points, unnest(lineage_arr || ''::text) AS taxon
WHERE taxon !~ '^(s|ss)__'
GROUP BY taxon, x, y
ORDER BY taxon, x, y;

ALTER TABLE boldmap_new ADD PRIMARY KEY (taxon, x, y);

GRANT SELECT ON boldmap_new TO boldview_app;

DROP TABLE IF EXISTS boldmap;
ALTER TABLE boldmap_new RENAME TO boldmap;
ALTER INDEX boldmap_new_pkey RENAME TO boldmap_pkey;

COMMIT;

-- visibility map lets tiles be drawn from the index
VACUUM ANALYZE boldmap;

SELECT count(*) AS rows, count(DISTINCT taxon) AS taxa,
	pg_size_pretty(pg_total_relation_size('boldmap')) AS size
FROM boldmap;
