<!-- treemap to filter the large map by taxon -->
<style>
/* keep treemap fixed at top of column, only the list of hits scrolls */
.side-treemap {
	display: flex;
	flex-direction: column;
	overflow: hidden;
}

.side-treemap > * {
	flex-shrink: 0;
}

.side-treemap > #maphits {
	flex: 1;
	min-height: 0;
	overflow-y: auto;
}

#treemap-path {
	padding: 0.5em;
	font-size: 0.8em;
}

#treemap {
	position: relative;
	height: 240px;
	margin: 0 0.5em;
}

.treemap-cell {
	position: absolute;
	box-sizing: border-box;
	overflow: hidden;
	padding: 2px;
	border: 1px solid var(--bg);
	background: var(--active-background);
	color: var(--text);
	font: inherit;
	font-size: 0.7em;
	text-overflow: ellipsis;
	cursor: pointer;
}

.treemap-cell:hover, .treemap-cell:focus {
	background: var(--hover-background);
}

.treemap-cell:disabled {
	background: var(--hover-background);
	cursor: default;
}
</style>

<script>
// Each level of the treemap comes from api.php?treemap=<taxon id>. Clicking a cell moves
// to that taxon and filters the map by it. The taxon is stored in the URL as #taxon=<id>,
// so back button, reload, and sharing links all work.

var TREEMAP_CELLS = 40; // most taxa to show at once

var treemap_first_id = '0';
var treemap_base_filter = '';	// any other filters on the map, e.g. recordset
var treemap_requests = 0;

//--------------------------------------------------------------------------------
// Björn Engdahl's split layout, sets x, y, w, h for each item
function treemap_layout(items, x, y, w, h) {
	if (items.length == 0) {
		return;
	}
	if (items.length == 1) {
		Object.assign(items[0], {x: x, y: y, w: w, h: h});
		return;
	}
	
	var total = items.reduce(function(sum, item) { return sum + item.size; }, 0);
	
	// split into two lists of roughly equal size
	var n = 1;
	var size = items[0].size;
	while (n < items.length - 1 
		&& Math.abs(total / 2 - size - items[n].size) <= Math.abs(total / 2 - size)) {
		size += items[n].size;
		n++;
	}
	
	var f = size / total;
	if (w > h) {
		treemap_layout(items.slice(0, n), x, y, w * f, h);
		treemap_layout(items.slice(n), x + w * f, y, w * (1 - f), h);
	} else {
		treemap_layout(items.slice(0, n), x, y, w, h * f);
		treemap_layout(items.slice(n), x, y + h * f, w, h * (1 - f));
	}
}

//--------------------------------------------------------------------------------
function treemap_label(name) {
	return name.replace(/^[a-z]+__/, '').replace(/_/g, ' ');
}

//--------------------------------------------------------------------------------
function treemap_draw(data, start) {
	var items = data.children.slice(start, start + TREEMAP_CELLS).map(function(child) {
		return {
			size: Math.log10(child.weight + 1), 
			label: treemap_label(child.name), 
			title: treemap_label(child.name) + ' (' + child.weight.toLocaleString() + ')',
			italic: /^(g|s|ss)__/.test(child.name),
			click: function() { treemap_go(child.id); }
		};
	});
	
	// Taxa that don't fit, click to see the next lot
	var next = start + TREEMAP_CELLS;
	var remaining = data.children.length - next;
	if (remaining > 0) {
		var label = '+ ' + remaining.toLocaleString() + ' ' + <?php echo json_encode(get_text(['map', 'more'])); ?>;
		items.push({
			size: Math.log10(remaining + 1), 
			label: label,
			title: label,
			click: function() { treemap_draw(data, next); }
		});
	}
	
	// BINs attached directly to this taxon
	if (data.bins > 0) {
		var label = data.bins.toLocaleString() + ' ' + <?php echo json_encode(get_text(['map', 'bins_only'])); ?>;
		items.push({size: Math.log10(data.bins + 1), label: label, title: label});
	}
	
	// Nothing below this taxon, so just show the taxon itself
	if (items.length == 0 && data.path.length > 0) {
		var name = treemap_label(data.path[data.path.length - 1].name);
		items.push({size: 1, label: name, title: name});
	}
	
	var treemap = document.getElementById('treemap');
	var width = treemap.clientWidth || 1;
	var height = treemap.clientHeight || 1;
	
	treemap_layout(items, 0, 0, width, height);
	
	treemap.textContent = '';
	items.forEach(function(item) {
		var cell = document.createElement('button');
		cell.className = 'treemap-cell';
		cell.textContent = item.label;
		cell.title = item.title;
		
		// use % so that cells follow any change in the width of the column
		cell.style.left = (100 * item.x / width) + '%';
		cell.style.top = (100 * item.y / height) + '%';
		cell.style.width = (100 * item.w / width) + '%';
		cell.style.height = (100 * item.h / height) + '%';
		
		if (item.italic) {
			cell.style.fontStyle = 'italic';
		}
		if (item.click) {
			cell.onclick = item.click;
		} else {
			cell.disabled = true;
		}
		treemap.appendChild(cell);
	});
}

//--------------------------------------------------------------------------------
// Breadcrumbs
function treemap_draw_path(path) {
	var element = document.getElementById('treemap-path');
	element.textContent = '';
	
	var steps = [{id: '0', name: <?php echo json_encode(get_text(['map', 'all_taxa'])); ?>}].concat(path);
	
	steps.forEach(function(step, i) {
		if (i > 0) {
			element.appendChild(document.createTextNode(' > '));
		}
		var last = (i == steps.length - 1);
		var node = document.createElement(last ? 'b' : 'a');
		node.textContent = treemap_label(step.name);
		if (!last) {
			node.href = '#';
			node.onclick = function() { 
				treemap_go(step.id); 
				return false; 
			};
		}
		element.appendChild(node);
	});
}

//--------------------------------------------------------------------------------
function treemap_go(id) {
	// triggers hashchange event, which does the work
	window.location.hash = 'taxon=' + id;
}

//--------------------------------------------------------------------------------
// Taxon in URL, if there is one
function treemap_hash_id() {
	var m = window.location.hash.match(/^#taxon=(\d+)$/);
	return m ? m[1] : null;
}

//--------------------------------------------------------------------------------
// Show taxon in treemap and (optionally) filter the map
function treemap_load(id, filter_map) {
	var request = ++treemap_requests;
	
	// clear points now so user can see something is happening, and so that we don't have 
	// to wait for any tiles that are still loading
	if (filter_map) {
		map_remove_data_layer(dataLayer);
	}

	fetch('api.php?treemap=' + id).then(function(response) {
		if (!response.ok) {
			throw new Error('Status Code: ' + response.status);
		}
		return response.json();
	}).then(function(data) {
		// ignore if user has already moved on
		if (request != treemap_requests) {
			return;
		}
		
		treemap_draw_path(data.path);
		treemap_draw(data, 0);
		
		if (filter_map) {
			var filters = treemap_base_filter ? [treemap_base_filter] : [];
			if (data.path.length > 0) {
				// encode name as it may contain characters used to delimit filters
				filters.push('taxon:' + encodeURIComponent(data.path[data.path.length - 1].name));
			}
			map_set_filter(filters.join(','));
		}
	}).catch(function(error) {
		console.log('Treemap failed to load. ' + error);
		
		// put back the points we cleared
		if (filter_map && request == treemap_requests) {
			map_set_filter(mapFilter);
		}
	});
}

//--------------------------------------------------------------------------------
// Call once the map exists. id is the taxon in the map's initial filter (0 if none)
function treemap_start(id) {
	treemap_first_id = id;
	treemap_base_filter = mapFilter.split(',').filter(function(f) { 
		return f != '' && !/^taxon:/.test(f); 
	}).join(',');
	
	window.addEventListener('hashchange', function() {
		treemap_load(treemap_hash_id() || treemap_first_id, true);
	});
	
	var hash_id = treemap_hash_id();
	treemap_load(hash_id || id, hash_id !== null);
}
</script>
