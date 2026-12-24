<?php

// https://github.com/Homebrew/homebrew-core/issues/137431#issuecomment-1710026379
putenv('PGGSSENCMODE=disable');

error_reporting(E_ALL);

require_once (dirname(__FILE__) . '/pg.php');
require_once (dirname(__FILE__) . '/filters.php');

// tile request will supply x,y and z (zoom level)

$x 		= 0;
$y 		= 0;
$zoom 	= 0;

define ('TILE_SIZE', 256);
define ('MARKER_SIZE', 12);
define ('LIMIT', 10000);
define ('BOLDMAP_ZOOM', 14); // zoom level of grid in boldmap table

$debug = false;
//$debug = true;

$filters = array();

if (isset($_GET['x']))
{
	$x = (Integer)$_GET['x'];
}

if (isset($_GET['y']))
{
	$y = (Integer)$_GET['y'];
}

if (isset($_GET['z']))
{
	$zoom = (Integer)$_GET['z'];
}

if (isset($_GET['filter']) && $_GET['filter'] != '')
{
	$filters = parse_filter_url_parameter($_GET['filter']);
}

//----------------------------------------------------------------------------------------
// Convert x,y,zoom tuple to latitude and longitude
function xyz_to_lat_long($x, $y, $zoom)
{
	$lon_lat = array();
	$n = pow(2, $zoom);

	$longitude_deg = $x / $n * 360.0 - 180.0;
	$latitude_rad = atan(sinh(M_PI * (1 - 2 * $y / $n)));
	$latitude_deg = $latitude_rad * 180.0 /  M_PI;

	$lon_lat = array($longitude_deg, $latitude_deg);

	return $lon_lat;
}

//----------------------------------------------------------------------------------------
// Convert tile to corresponding bounding box in lat,lon coordinates. We inflate 
// this by the size of the marker so that we can draw parts of markers whose centre
// is outside the tile (otherwise markers near tile edges will be clipped)
function xyz_to_bounding_box($x, $y, $zoom)
{
	$obj = new stdclass;
	
	$lon_lat = xyz_to_lat_long($x, $y, $zoom);
	
	$obj->top_left = new stdclass;
	$obj->top_left->lat = $lon_lat[1];
	$obj->top_left->lon = $lon_lat[0];

	$lon_lat = xyz_to_lat_long($x + 1, $y + 1, $zoom);
	
	$obj->bottom_right = new stdclass;
	$obj->bottom_right->lat = $lon_lat[1];
	$obj->bottom_right->lon = $lon_lat[0];
	
	// inflate
	if (1)
	{
		$dx = (abs($obj->top_left->lon - $obj->bottom_right->lon))/ TILE_SIZE;
		$dx *= 2 * MARKER_SIZE;
		
		$dy = (abs($obj->top_left->lat - $obj->bottom_right->lat))/ TILE_SIZE;
		$dy *= 2 * MARKER_SIZE;
	
		$obj->top_left->lat = min(90, $obj->top_left->lat + $dy);
		$obj->bottom_right->lat = max(-90, $obj->bottom_right->lat - $dy);
	
		$obj->top_left->lon = max(-180, $obj->top_left->lon - $dy);
		$obj->bottom_right->lon = min(180, $obj->bottom_right->lon + $dy);
		
	}
	return $obj;
}

//----------------------------------------------------------------------------------------
// Get dots to draw on a tile as a list of (x, y, count), where x and y are pixels within
// the tile. The database merges barcodes that are in the same 2 x 2 pixel cell. Returns 
// null if there is a problem.
function get_dots($x, $y, $zoom, $filters, $envelope)
{
	global $db;
	
	$cells = TILE_SIZE / 2; // cells along each side of tile
	$margin = MARKER_SIZE / 2; // in cells, include markers that overlap edge of tile
	
	$result = false;
	
	// taxon to look up in summary table, '' is all taxa
	$taxon = null;
	if (count($filters) == 0)
	{
		$taxon = '';
	}
	else if (count($filters) == 1 && isset($filters['taxon']))
	{
		$taxon = $filters['taxon'];
	}
	
	// Few enough barcodes that we can go straight to boldvector
	$is_small = $taxon !== null && preg_match('/^(s__|ss__|BOLD:)/', $taxon);
	
	if ($taxon !== null && !$is_small && $zoom >= 0 && $zoom <= BOLDMAP_ZOOM)
	{
		// See sql/create_boldmap.sql. If the table doesn't exist this query fails and
		// we use boldvector instead.
		$shift = BOLDMAP_ZOOM - $zoom;
		
		$result = @pg_query_params($db, "SELECT x >> $shift AS cx, y >> $shift AS cy, SUM(n) AS n 
			FROM boldmap 
			WHERE taxon = $1 AND x >= $2 AND x < $3 AND y >= $4 AND y < $5
			GROUP BY 1, 2", 
			array(
				$taxon,
				($x * $cells - $margin) << $shift,
				(($x + 1) * $cells + $margin) << $shift,
				($y * $cells - $margin) << $shift,
				(($y + 1) * $cells + $margin) << $shift
			));
	}
	
	if (!$result)
	{
		// Only join boldmeta if we need it
		$from = 'boldvector';
		if ($taxon === null)
		{
			$from .= ' INNER JOIN boldmeta USING(processid)';
		}
		
		$where = "ST_Intersects(boldvector.coord, ST_MakeEnvelope(" . join(',', $envelope) . "))";
		
		$filter_sql = filters_to_sql($filters);
		if ($filter_sql != '')
		{
			$where .= ' AND ' . $filter_sql;
		}
		
		// The limit stops large queries taking too long, but means we miss some points
		$limit = $is_small ? '' : 'LIMIT ' . LIMIT;
		
		$n = pow(2, $zoom) * $cells; // cells along each side of the world
		
		$result = pg_query($db, "SELECT 
			floor((ST_X(coord) + 180) / 360 * $n)::int AS cx,
			floor((1 - ln(tan(radians(ST_Y(coord))) + 1 / cos(radians(ST_Y(coord)))) / pi()) / 2 * $n)::int AS cy,
			COUNT(*) AS n
			FROM (SELECT boldvector.coord FROM $from WHERE $where $limit) AS points
			WHERE ST_Y(coord) BETWEEN -85.05 AND 85.05
			GROUP BY 1, 2");
	}
	
	if (!$result)
	{
		return null;
	}
	
	$dots = array();
	while ($row = pg_fetch_row($result))
	{
		// centre of cell
		$dots[] = array(
			($row[0] - $x * $cells) * 2 + 1, 
			($row[1] - $y * $cells) * 2 + 1, 
			(int)$row[2]
			);
	}
	
	return $dots;
}

//----------------------------------------------------------------------------------------


if (1)
	{

	// Create SVG tile
	$xml = '<?xml version="1.0" encoding="UTF-8"?>
	<svg xmlns:xlink="http://www.w3.org/1999/xlink" 
	xmlns="http://www.w3.org/2000/svg" 
	width="' . TILE_SIZE . '" height="' . TILE_SIZE . '">
	   <style type="text/css">
		  <![CDATA[     
		  ]]>
	   </style>
	 <g>';

	// Border for debugging
	if ($debug)
	{
		$xml .= '<rect id="border" x="0" y="0" width="' . TILE_SIZE . '" height="' . TILE_SIZE . '" style="stroke-width:1;fill:none;stroke:rgb(192,192,192);" />';	
		$xml .= '<text x="10" y="15">' . $x . ' ' . $y . ' ' . $zoom . '</text>';		
	}
	 
	$bounding_box = xyz_to_bounding_box($x, $y, $zoom);


	if ($debug)
	{
		$xml .= '<text x="10" y="20" style="font-size:12px">' . json_encode($bounding_box) . '</text>';
	}
	
	// bounds to filter points
	$min_lon_lat = array(
		min($bounding_box->top_left->lon, $bounding_box->bottom_right->lon),
		min($bounding_box->top_left->lat, $bounding_box->bottom_right->lat),
		);
	
	$max_lon_lat = array(
		max($bounding_box->top_left->lon, $bounding_box->bottom_right->lon),	
		max($bounding_box->top_left->lat, $bounding_box->bottom_right->lat),	
		);
		
	$values = array();

	$values[] = $bounding_box->top_left->lon;
	$values[] = $bounding_box->bottom_right->lat;
	$values[] = $bounding_box->bottom_right->lon;
	$values[] = $bounding_box->top_left->lat;
	$values[] = 4326; 

	$dots = get_dots($x, $y, $zoom, $filters, $values);
	
	if ($dots === null)
	{
		// don't let anyone cache an empty tile because the database had a problem
		header('HTTP/1.1 500 Internal Server Error');
		exit();
	}
	
	// Draw, grouping dots by opacity so that styles aren't repeated for every dot
	$groups = array();
	foreach ($dots as $dot)
	{
		list($x_pos, $y_pos, $count) = $dot;
		$level = min(3, strlen((string)$count) - 1); // order of magnitude
		$groups[$level][] = '<circle cx="' . $x_pos . '" cy="' . $y_pos . '" r="' . (MARKER_SIZE / 2) . '"/>';
	}
	
	ksort($groups); // so places with most barcodes are on top
	
	$opacity = array(0.4, 0.6, 0.8, 0.9);
	
	foreach ($groups as $level => $circles)
	{
		$xml .= '<g fill="#333399" stroke="#33CCFF" fill-opacity="' . $opacity[$level] . '">' 
			. join('', $circles) . '</g>';
	}

	$xml .= '
		  </g>
		</svg>';
	

	// Serve up tile	
	header("Content-type: image/svg+xml");

	if (!$debug)
	{
		// Points only change when we load a new BOLD release, so OK to cache for a day
		header("Cache-Control: public, max-age=86400");
	}

	echo $xml;

}


?>
