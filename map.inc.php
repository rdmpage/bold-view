<!-- leaflet -->
<link rel="stylesheet" href="js/leaflet-0.7.3/leaflet.css" />
<script src="js/leaflet-0.7.3/leaflet.js" type="text/javascript"></script>

<link rel="stylesheet" href="js/leaflet.draw/leaflet.draw.css" />
<script src="js/leaflet.draw/leaflet.draw.js" type="text/javascript"></script>

<!-- turf.js — client-side geospatial analysis (buffering, etc.) -->
<script src="js/turf@6.min.js" type="text/javascript"></script>

<style>
.mydivicon{
	width: 12px
	height: 12px;
	border-radius: 10px;
	/* background: #408000; */
	background: #333399; 
	border: 1px solid #33CCFF;
	opacity: 0.85;
}	  
</style>

<script>
var map;
var geojson = null;
var drawnItems = null;

var dataLayer = null;

var mapFilter = '';		// filter currently applied to large map
var lastSearch = null;	// last region the user searched
var searchCount = 0;	// so we can ignore results from superseded searches

// http://gis.stackexchange.com/a/116193
// http://jsfiddle.net/GFarkas/qzdr2w73/4/
var icon = new L.divIcon({className: 'mydivicon'});		

//--------------------------------------------------------------------------------
function onEachFeature(feature, layer) {
	if (feature.properties && feature.properties.name) {
		//console.log(feature.properties.popupContent);
		// content must be a string, see http://stackoverflow.com/a/22476287
		layer.bindPopup(String(feature.properties.name));
	}
}	
	
//--------------------------------------------------------------------------------
function create_map(id) {
	map = new L.Map(id);

	// create the tile layer with correct attribution
	var layerUrl = '';
	var layerAttrib = '';
	
	// https://stackoverflow.com/a/57795495
	if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
		layerUrl='https://{s}.tile.thunderforest.com/transport-dark/{z}/{x}/{y}.png?apikey=<?php echo getenv('THUNDERFOREST_API_KEY') ?>';
		layerAttrib = 'Map © <a href="https://www.thunderforest.com/">Thunderforest</a>, data © <a href="http://openstreetmap.org">OpenStreetMap</a> contributors';	
	} else {
	 // default OpenStreetMap
	 layerUrl='https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
	 layerAttrib = 'Map data © <a href="http://openstreetmap.org">OpenStreetMap</a> contributors';	
	}
	
	layer = new L.TileLayer(layerUrl, {minZoom: 1, maxZoom: 16, attribution: layerAttrib});	

	map.setView(new L.LatLng(0, 0), 4);
	map.addLayer(layer);	
}

//--------------------------------------------------------------------------------
function clear_map() {
	if (geojson) {
		map.removeLayer(geojson);
	}
}	

//--------------------------------------------------------------------------------
function add_data(data) {	
	clear_map();

	geojson = L.geoJson(data.features, { 
		pointToLayer: function (feature, latlng) {
			return L.marker(latlng, {
				icon: icon});
		},			
		style: function (feature) {
			return feature.properties && feature.properties.style;
		},
		onEachFeature: onEachFeature,
	}).addTo(map);
	
	// Open popups on hover
	geojson.on('mouseover', function (e) {
		e.layer.openPopup();
	});
	
	/*
	"type": "FeatureCollection",
"features": [
  {
	"type": "Feature",
	"geometry": {
	  "type": "Point",
	  "coordinates": [
		30.135,
		-24.052
	  ]
	},
	"properties": {
	  "name": "AMPSA365-13"
	}
  },
  */
	
	minx = 180;
	miny = 90;
	maxx = -180;
	maxy = -90;
	
	for (var i in data.features) {	   
		minx = Math.min(minx, data.features[i].geometry.coordinates[0]);
		miny = Math.min(miny, data.features[i].geometry.coordinates[1]);
		maxx = Math.max(maxx, data.features[i].geometry.coordinates[0]);
		maxy = Math.max(maxy, data.features[i].geometry.coordinates[1]);
	}
	var min_size = 2;
	
	if (maxx - minx < min_size) {
		minx -= min_size/2;
		maxx += min_size/2;
	}
	if (maxy - miny < min_size) {
		miny -= min_size/2;
		maxy += min_size/2;
	}
	
	bounds = L.latLngBounds(L.latLng(miny,minx), L.latLng(maxy,maxx));
	map.fitBounds(bounds);
}

function create_large_map(id, controls = true, filter = '') {
	map = new L.Map(id);

	// create the tile layer with correct attribution
	var layerUrl = '';
	var layerAttrib = '';
	// https://stackoverflow.com/a/57795495
	if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
		layerUrl='https://{s}.tile.thunderforest.com/transport-dark/{z}/{x}/{y}.png?apikey=<?php echo getenv('THUNDERFOREST_API_KEY') ?>';
		layerAttrib = 'Map © <a href="https://www.thunderforest.com/">Thunderforest</a>, data © <a href="http://openstreetmap.org">OpenStreetMap</a> contributors';	
	} else {
	 // default OpenStreetMap
	 layerUrl='https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
	 layerAttrib = 'Map data © <a href="http://openstreetmap.org">OpenStreetMap</a> contributors';	
	}
	
	layer = new L.TileLayer(layerUrl, {minZoom: 1, maxZoom: 16, attribution: layerAttrib});	

	map.setView(new L.LatLng(0, 0), 4);
	map.addLayer(layer);	

	mapFilter = filter;
	
	/* This is where we add custom tiles, e.g. with data points */
	map_add_data_layer(filter);
	
	// controls to draw polygons
	if (controls) {
		drawnItems = new L.FeatureGroup();
		map.addLayer(drawnItems);			
		
		var drawControl = new L.Control.Draw({
			position: 'topleft',
			draw: {
				marker: false, // turn off marker
				polygon: {
					shapeOptions: {
						color: 'purple'
					},
					allowIntersection: false,
					drawError: {
						color: 'orange',
						timeout: 1000
					},
					showArea: true,
					metric: false,
					repeatMode: true
				},
				polyline: false,
				rect: {
					shapeOptions: {
						color: 'green'
					},
				},
				circle: false
			},
			edit: {
				featureGroup: drawnItems
			}
		});
		map.addControl(drawControl);	
		map.on('draw:created', function (e) {
			var type = e.layerType,
				layer = e.layer;
	
			drawnItems.addLayer(layer);
			map_search(layer.toGeoJSON(), mapFilter);
		
		});						
		map.on('draw:deleted', function (e) {
			if (drawnItems.getLayers().length == 0) {
				lastSearch = null;
			}
		});
	}	

}

function map_add_data_layer (filter) {
	dataLayer = new L.TileLayer('api_tile.php?x={x}&y={y}&z={z}' 
		//+ "&t=" + Date.now(), 
		+ "&filter=" + encodeURIComponent(filter),
		{minZoom: 0, maxZoom: 14, attribution: 'BOLD'});

	map.addLayer(dataLayer);	
	return dataLayer;
}

// Change filter on large map, keeping the current view. If user has searched a region
// then redo that search so that the hits match the points on the map.
function map_set_filter(filter) {
	mapFilter = filter;
	map_remove_data_layer(dataLayer);
	map_add_data_layer(filter);
	
	if (lastSearch) {
		map_search(lastSearch, filter, false);
	}
}

function map_remove_data_layer(layer) {
	if (layer) {
		// Leaflet 0.7 doesn't cancel tiles that are still loading when a layer is removed. 
		// Browsers limit the number of connections to a server, so cancel them ourselves
		// otherwise any new requests have to wait for tiles we no longer want.
		for (var i in layer._tiles) {
			var tile = layer._tiles[i];
			if (!tile.complete) {
				tile.onload = tile.onerror = null;
				tile.src = L.Util.emptyImageUrl;
			}
		}
		map.removeLayer(layer);
		layer = null;
	}
}

// set bounds of map to enclose polygon
function map_fit_bounds(s) {

	var polygon = JSON.parse(s);
	
	//console.log(JSON.stringify(polygon));

	var minx = 180;
	var miny = 90;
	var maxx = -180;
	var maxy = -90;
	
	for (var i in polygon.coordinates[0]) {
		minx = Math.min(minx, polygon.coordinates[0][i][0]);
		miny = Math.min(miny, polygon.coordinates[0][i][1]);
		maxx = Math.max(maxx, polygon.coordinates[0][i][0]);
		maxy = Math.max(maxy, polygon.coordinates[0][i][1]);
		
		// console.log(polygon.coordinates[0][i]);
	}
	var min_size = 2;
	
	if (maxx - minx < min_size) {
		minx -= min_size/2;
		maxx += min_size/2;
	}
	if (maxy - miny < min_size) {
		miny -= min_size/2;
		maxy += min_size/2;
	}
	
	

 	bounds = L.latLngBounds(L.latLng(miny,minx), L.latLng(maxy,maxx));
	map.fitBounds(bounds);
}

function map_search(geo, filter = '', move = true) {

	lastSearch = geo;
	var thisSearch = ++searchCount;

	// clear stuff
	document.getElementById('maphits').innerHTML = "<?php echo get_text(['map', 'searching']); ?>";
	
	// move to where search is
	for (var i in geo.geometry.coordinates) {
		  minx = 180;
		  miny = 90;
		  maxx = -180;
		  maxy = -90;
  
		  for (var j in geo.geometry.coordinates[i]) {
			minx = Math.min(minx, geo.geometry.coordinates[i][j][0]);
			miny = Math.min(miny, geo.geometry.coordinates[i][j][1]);
			maxx = Math.max(maxx, geo.geometry.coordinates[i][j][0]);
			maxy = Math.max(maxy, geo.geometry.coordinates[i][j][1]);
		  }
		}
	
	if (move) {
		bounds = L.latLngBounds(L.latLng(miny,minx), L.latLng(maxy,maxx));
		map.fitBounds(bounds);
	}
		
	console.log(JSON.stringify(geo, null, 2));	
		
	var url = "api.php?geojson=" + encodeURIComponent(JSON.stringify(geo));
	
	if (filter != '')
	{
		url += '&filter=' + encodeURIComponent(filter);
	}
	
	fetch(url).then(
		function(response){
			if (thisSearch != searchCount) {
				return;
			}
			if (response.status != 200) {
				console.log("Looks like there was a problem. Status Code: " + response.status);
				document.getElementById("maphits").innerHTML = "404";
				return;
			}
					
			response.json().then(function(data) {					
				if (thisSearch != searchCount) {
					return;
				}
				//var html = JSON.stringify(data);
				
				var html = '';
				
				html += '<div style="padding:1em;">';
				
				html += '<ul class="media-list">';
				
				for (var i in data.hits)
				{
					html += '<li class="media-item">';
					
					if (data.hits[i].images) {
						var mi = data.hits[i].images[0];
						html += '<img class="media-figure" src="' + mi.src + '"'
						     + (mi.fallback_src ? ' onerror="this.onerror=null;this.src=\'' + mi.fallback_src + '\'"' : '')
						     + '>';
					} else {
						html += '<img class="media-figure" src="images/100x100.png">';					
					}
					
					html += '<div class="media-body">';
					html += '<h3 class="media-title">';
					//html += '<a href="?record=' + data.hits[i].processid + '">';
					html += '<a href="record/' + data.hits[i].processid + '">';
					html += data.hits[i].processid;
					html += '</a>';
					html += '</h3>';
					
					html += '<p>';
					if (data.hits[i].bin_uri) {
						html += data.hits[i].bin_uri;
					}
					html += '</p>';
					
					html += '</div>';


					html += '</li>';
				}
				html += '</ul>';
				
				html += '</div>';
				
				
				document.getElementById("maphits").innerHTML = html;
			});
	});
}

//--------------------------------------------------------------------------------
// Render a BIN map GeoJSON FeatureCollection (mixed Points and Polygons).
// Points are drawn as circle markers; polygons are buffered with turf.js
// (giving rounded corners) and filled with the BIN colour from
// feature.properties.color.  Fits the map to the layer bounds.
function add_bin_map_data(data) {
	clear_map();

	// Buffer polygon features so corners are rounded.
	// turf.buffer uses kilometres; 25 km gives a visible but not excessive margin.
	var features = data.features.map(function(f) {
		if (f.geometry && f.geometry.type === 'Polygon') {
			var buffered = turf.buffer(f, 25, {units: 'kilometers'});
			buffered.properties = f.properties; // preserve colour etc.
			return buffered;
		}
		return f;
	});

	geojson = L.geoJson(features, {
		pointToLayer: function(feature, latlng) {
			return L.circleMarker(latlng, {
				radius: 5,
				fillColor: feature.properties.color || '#333399',
				color: '#ffffff',
				weight: 1,
				opacity: 1,
				fillOpacity: 0.85
			});
		},
		style: function(feature) {
			if (feature.geometry.type === 'Point') return {};
			var c = feature.properties.color || '#333399';
			return {
				color: c,
				fillColor: c,
				fillOpacity: 0.2,
				weight: 1.5
			};
		},
		onEachFeature: function(feature, layer) {
			var props = feature.properties;
			if (props.processid) {
				var label = props.processid;
				if (props.identification) label += '<br>' + props.identification;
				layer.bindPopup(label);
			} else if (props.bin_uri) {
				layer.bindPopup(props.bin_uri + ' (' + props.count + ' records)');
				layer.on('mouseover', function() { this.openPopup(); });
				layer.on('mouseout',  function() { this.closePopup(); });
			}
		}
	}).addTo(map);

	if (geojson.getBounds().isValid()) {
		map.fitBounds(geojson.getBounds(), {padding: [10, 10]});
	}
}
</script>