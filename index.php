<?php

error_reporting(E_ALL);

require_once (dirname(__FILE__) . '/config.inc.php');
require_once (dirname(__FILE__) . '/core.php');
require_once (dirname(__FILE__) . '/language.php');
require_once (dirname(__FILE__) . '/taxonomy/taxonomy.php');

//----------------------------------------------------------------------------------------
function html_start($title = '')
{
	global $config;

	echo '<html>';
	
	echo '<head>';
	
	echo '<meta charset="utf-8" />';
		
	echo '<!-- base -->
    	<base href="' . $config['web_root'] . '" /><!--[if IE]></base><![endif]-->';
    	
    if ($title == '')
    {
    	$title = $config['site_name'];
    }
    	
    echo '<title>' . $title . '</title>';   	
		
	require_once(dirname(__FILE__) . '/map.inc.php');
	
	echo '<style>';
	
	require_once (dirname(__FILE__) . '/root.css.inc.php');
	require_once (dirname(__FILE__) . '/body.css.inc.php');


echo '
.content {
	display:flex;
}

/* main column */
.main {
	width:90vw;
	padding:1em;
	margin:auto;
}

.main_with_map {
	width:calc(100vw - var(--side-width));
	padding:0;
	margin:0;
}

#map {
	width:auto;
	height:calc(100vh - var(--nav-height)); 	
	background:gray;
}

#filtered_map {
	width:auto;
	height:40vh;	
	background:gray;
	border-radius: 0.5em;
}


/* right column */
.side {
	width: var(--side-width);
	/* border-left:1px solid #ddd; */
	height:calc(100vh - var(--nav-height)); 
	overflow-y:auto;
}	


#small_map {
	width:100%;
	height:30vh;
	border-radius:0.5em;
}

#bin_map {
	width:100%;
	height:40vh;
	border-radius:0.5em;
}
';



require_once (dirname(__FILE__) . '/column.css.inc.php');
require_once (dirname(__FILE__) . '/dot.css.inc.php');
require_once (dirname(__FILE__) . '/gallery.css.inc.php');
require_once (dirname(__FILE__) . '/license.css.inc.php');
require_once (dirname(__FILE__) . '/media.css.inc.php');
require_once (dirname(__FILE__) . '/nav.css.inc.php');
require_once (dirname(__FILE__) . '/panel.css.inc.php');
require_once (dirname(__FILE__) . '/taxonomy.css.inc.php');
require_once (dirname(__FILE__) . '/treetable.css.inc.php');

echo '</style>' . "\n";

require_once (dirname(__FILE__) . '/vega.js.inc.php');
	
echo '<script>' . "\n";

require_once (dirname(__FILE__) . '/panel.js.inc.php');
require_once (dirname(__FILE__) . '/search.js.inc.php');

echo '</script>' . "\n";

	
	echo '</head>';
	
	echo '<body>';
	
	/*
	echo '<h3>Cookie</h3>';
	echo '<pre>';
	print_r($_COOKIE);
	echo '</pre>';
	*/

	
	$lang_switcher = '';
	if (!empty($config['show_language_switcher']))
	{
		$current_lang = get_language();
		foreach ($config['languages'] as $lang)
		{
			if ($lang === $current_lang)
			{
				$lang_switcher .= '<li><span style="opacity:0.5">' . get_language_name($lang) . '</span></li>';
			}
			else
			{
				$lang_switcher .= '<li><a href="' . $config['web_root'] . '?lang=' . $lang . '">' . get_language_name($lang) . '</a></li>';
			}
		}
	}

	echo '<nav>
	<ul>
		<li><a href=".">' . get_text(['nav', 'home']) . '</a></li>
		<li>
			<input class="search" id="search" type="text" placeholder="' . get_text(['nav', 'search']) . '">
		</li>
		<li><a href="taxon/id/713">' . get_text(['nav', 'taxonomy']) . '</a></li>
		<li><a href="map">' . get_text(['nav', 'map']) . '</a></li>
		<li><a href="blast">' . get_text(['nav', 'blast']) . '</a></li>
		<li><a href="labs">' . get_text(['nav', 'labs']) . '</a></li>
		<li><a href="https://github.com/rdmpage/bold-view/issues" target="_new">' . get_text(['nav', 'feedback']) . '</a></li>
		' . $lang_switcher . '
	</ul>
	</nav>';
	
	echo '<div class="content">';
}

//----------------------------------------------------------------------------------------
function html_end()
{
	echo '</div>'; // content
	
	echo '<script>' . "\n";
	require_once (dirname(__FILE__) . '/keypress.js.inc.php');
	echo '</script>' . "\n";

	echo '</body>';
	echo '</html>';
}

//----------------------------------------------------------------------------------------
// Home page, or badness happened
function default_display($error_msg = '')
{
	html_start();

	echo '<div class="main">';
	
	if ($error_msg != '')
	{
		echo '<div><strong>Error!</strong> ' . $error_msg . '</div>';
	}
	else
	{
		echo '<h1>BOLD View</h1>';
		
		echo '<p>BOLD View is an tool to explore DNA barcode data. This version is based on data from <a href="https://bench.boldsystems.org/index.php/datapackage?id=BOLD_Public.06-Sep-2024">BOLD_Public.06-Sep-2024</a>.</p>';
		
		
		echo '<section style="display: flex;justify-content: center;align-items: stretch;margin: 2rem auto;gap: 1.5em;">';
  		echo '<div style="flex: 1 1 300px;border-radius: 0.5em;border:1px solid var(--input-border);text-align: center;padding:1em;">';
  		echo '<h3>Geography</h3>';
  		echo '<img height="128" src="images/map.png">';
  		echo '</div>';


  		echo '<div style="flex: 1 1 300px;border-radius: 0.5em;border:1px solid var(--input-border);text-align: center;padding:1em;">';
  		echo '<h3>Phylogeny</h3>';
  		echo '<img height="128" src="images/tree.png">';
  		echo '</div>';
  		
  		echo '<div style="flex: 1 1 300px;border-radius: 0.5em;border:1px solid var(--input-border);text-align: center;padding:1em;">';
  		echo '<h3>Taxonomy</h3>';
  		echo '<img height="128" src="images/classification.png">';
  		echo '</div>';
  		

  		echo '</section>';
		
		
		echo '<h2>Starting points</h2>';
		
		echo '<ul>';
		
		echo '<li>Main features</li>';
		echo '<ul>';
		echo '<li>A browseable <a href="map">map</a> of barcodes.</li>';
		echo '<li>Find barcodes that <a href="blast"> match</a> a sequence using vector search.</li>';		
		echo '</ul>';
		
		echo '<li>Barcodes</li>';
		echo '<ul>';
		echo '<li>View a barcode for a stingless bee <i>Hypotrigona</i> from South Africa: <a href="record/KMPPA063-18">KMPPA063-18</a>.</li>';
		echo '<li>View a barcode for a gecko <i>Tropiocolotes tripolitanus</i> with multiple BINs <a href="record/REWSS381-22">REWSS381-22</a></li>';
		echo '<li>View a barcode for a Fijian bee <i>Homalictus nadarivatu</i> with interesting tree <a href="record/GBMNC45937-20">GBMNC45937-20</a></li>';
		echo '<li>View a barcode (<a href="record/ANGBF37031-19">ANGBF37031-19</a>) that is part of a BIN labelled with synonyms (<i>Apogon smithi</i> and <i>Jaydia smithi</i>), see "Exploring artificial neural networks for the curation of DNA barcode reference libraries..." <a href="https://doi.org/10.22541/au.172374899.92498971/v1">doi:10.22541/au.172374899.92498971/v1</a>.</li>';
		
		echo '<li>View a barcode (<a href="record/GBMNC29092-20">GBMNC29092-20</a>) that is part of a clade of unnamed species of "Ariophantidae" in BOLD but we have names (see <a href="https://doi.org/10.1163/18759866-BJA10013">doi:10.1163/18759866-BJA10013</a>). We also have records in <a href="https://www.gbif.org/dataset/16764f37-df6d-4ca9-abba-07a17e60b23e">GBIF</a> 
		from this paper via <a href="https://tb.plazi.org/GgServer/summary/BE558D57A47D4B43FF9A80386371BE43">Plazi</a>, but these contain errors and do not include accession numbers.</li>';
		
		echo '<li>View a barcode (<a href="record/SICOD1591-19">SICOD1591-19</a>) that has a specimen code USNMENT1566178 that is missing one digit (a leading "0") from the code for the same specimen in <a href="https://www.gbif.org/occurrence/3758719393">GBIF</a>. GBIF does not know that this specimen has been sequenced.</li>';

		echo '<li>View a barcode (<a href="record/GBCOC12389-23">GBCOC12389-23</a>) for the snake genus <i>Sinomicrurus</i> that is identified only as "Chordata"</li>';
		
		echo '<li>View a barcode (<a href="record/GACS2982-19">GACS2982-19</a>) for a spider genus based on Genbank sequence that has subsequently been described (<a href="https://doi.org/10.54102/ajt.unvpo">doi:10.54102/ajt.unvpo</a>). Note that barcode lacks coordinates but matches GBIF record <a href="https://www.gbif.org/occurrence/1086173127">1086173127</a>) that does.</li>';
		
		echo '<li>View a barcode (<a href="record/GBMOR866-13">GBMOR866-13</a>) for a cricket endemic to New Caledonia that lacks coordinates, but specimen MNHN:ENSIF 2785 matches GBIF record <a href="https://www.gbif.org/occurrence/583403653">583403653</a>) that does. See also <a href="https://doi.org/10.1371/journal.pone.0048047">doi:10.1371/journal.pone.0048047</a>.</li>';

		echo '<li>View a barcode (<a href="record/GBCAA23334-24">GBCAA23334-24</a>) for a Chinese cricket that lacks coordinates, but GenBank record (<a href="https://www.ncbi.nlm.nih.gov/nuccore/OP799996">OP799996</a>) has isolate number with code based on lcations in supplementary material in paper (see <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10475508">PMC10475508</a>).</li>';

		echo '<li>View a barcode (<a href="record/GBMA14310-15">GBMA14310-15</a>) for a rodent that lacks full name or coordinates, but paper
		has both in supplementary material (see <a href="https://doi.org/10.1093/zoolinnean/zlaa040">doi:10.1093/zoolinnean/zlaa040</a>).</li>';
		

		echo '<li>View a barcode (<a href="record/BIPR006-13">BIPR006-13</a>) for a <i>Nephotettix virescens</i> that 
		is one example of a doubtful sequence listed in "The devil is in the details: Problems in DNA barcoding practices indicated by systematic evaluation of insect barcodes" (<a href="https://doi.org/10.3389/fevo.2023.1149839">doi:10.3389/fevo.2023.1149839</a>).</li>';	


		echo '<li>View a barcode (<a href="record/GMAEA6199-22">GMAEA6199-22</a>) for Strepsiptera (likely to be <i>Elenchus varleyi</i>) that is discusse din blog post (<a href="https://iphylo.blogspot.com/2026/03/using-ai-to-understand-dna-barcoding.html">Using AI to understand a DNA barcoding mystery</a>).</li>';	

		
		echo '<li>View a bee barcode (<a href="record/SICOB837-18">SICOB837-18</a>) for <i>Nomia terminata</i> that is in GBIF (<a href="https://www.gbif.org/occurrence/2986797345">2986797345</a>) as <i>Maculonomia terminata</i>. The GBIF record doesn\'t mention the barcode or GenBank sequence, but the photo shows the BOLD processid. <i>Nomia terminata</i> is the original name for <i>Maculonomia terminata</i>, see <a href="https://bionames.org/references/b86283447dbf4d793cfb1b17aefc8d5b">Classification of the Nomiinae of the Oriental region, New Guinea and the Pacific Ocean islands (Hymenoptera: Apoidea Halictidae)</a> </li>';	
		
		echo '<li> View a collembola barcode (<a href="record/GBMNE18123-21">GBMNE18123-21</a> that is part of a BIN where it appears that every sequence is duplicated, where one is the BOLD record, the other is the same record in GenBank. The BOLD sequences have a scientific name, the GenBank onces do not. Species is <i>Desoria calderonis</i>, described in <a href="https://doi.org/10.5852/ejt.2021.787.1599">doi:10.5852/ejt.2021.787.1599</a>.</li>';
		
		echo '<li> View a trichoptera barcode (<a href="record/GBMNE18123-21">NTSMB174-09</a> that has name "Smicridea R. n. sp. 18 BR" and catalogue number UMSP000088771. GenBank accession KX143199 comes from <a href="https://doi.org/10.1098/rstb.2016.0025">doi:10.1098/rstb.2016.0025</a>, but species is described in <a href="https://doi.org/10.1111/aen.12417">doi:10.1111/aen.12417</a> which has table listing voucher codes and BOLD barcodes. "Smicridea R." resumably refers to <i>Smicridea (Rhyacophylax)</i>. </li>';
		
		echo '<li> View a barcode (<a href="record/GBGL0272-06">GBGL0272-06</a> for <i>Phauda bicolor</i>, BOLD does not have coordinates but locality is "Indonesia, ID, North Sumatra,Purba, 1 km S Seribudolok, 2o54`59``N 98o38`24``E, 1380 m, 03.02". <i>Phauda bicolor</i> is descrbed in <a href="https://biostor.org/reference/144878">Phauda bicolor sp. n. from North Sumatra (Indonesia) (Zygaenidae: Phaudinae)</a> </li>';
		
		
		echo '</ul>';
		
		echo '<li>BINs</li>';
		echo '<ul>';
		echo '<li>View a BIN for ant-mimicing spiders in Borneo: <a href="bin/BOLD:ACO6074">BOLD:ACO6074</a>.</li>';
		echo '<li>View a BIN which includes holotype (<a href="record/PNGTY1822-15">PNGTY1822-15</a>): <a href="bin/BOLD:ACA8529">BOLD:ACA8529</a></li>';
		echo '<li>View a BIN with two taxonomic names, one for each sex <a href="bin/BOLD:ACG2612">BOLD:ACG2612</a> (see <a href="https://doi.org/10.54102/ajt.df83w" target="_new">doi:10.54102/ajt.df83w</a>)</li>';
		echo '<li>View a BIN (<a href="bin/BOLD:AAD8883">BOLD:AAD8883</a>) with a messy taxonomy involving synonyms and non-synomyms.</li>';
		echo '</ul>';
		
		
		echo '<li>Taxonomy</li>';
		echo '<ul>';
		echo '<li>View taxonomy for <a href="?taxonname=g__Homalictus"><i>Homalictus</i></a> which Wikipedia says is not a genus.</li>';
		echo '<li>View taxonomy for <a href="?taxonname=g__Mabuya"><i>Mabuya</i></a> which Wikipedia says is a "wastebasket taxon".</li>';
		echo '<li>View taxonomy for <a href="?taxonname=o__Anaspidacea">Anaspidacea</a> which are mostly found in Tasmania, but BOLD lacks this information.</li>';

		echo '</ul>';
		
		echo '<li>Record sets</li>';
		echo '<ul>';
		echo '<li>View recordset <a href="recordset/DS-2019PHY">DS-2019PHY</a> which lacks a DOI but is cited by "Microbiome and environment explain the absence of correlations between consumers and their diet in Bornean microsnails" (<a href="https://doi.org/10.1002/ecy.3237">doi:10.1002/ecy.3237</a>).</li>';
		echo '<li>View recordset <a href="recordset/DS-SATYP1">DS-SATYP1</a> which comprises type specimens of saturniid moths.</li>';		
		echo '<li>View recordset <a href="recordset/DS-PREYARMY">DS-PREYARMY</a> containing army ant prey, the army ants themselves are in <a href="recordset/DS-NEOARMY">DS-NEOARMY</a>, see "Hunting habits die hard: Conserved prey preferences in army ants across two distant neotropical rainforests" <a href="https://doi.org/10.1002/ecs2.4812">doi:10.1002/ecs2.4812</a>.</li>';
		echo '<li>View recordset <a href="recordset/DS-ALLSAT">DS-ALLSAT</a> containing lots of images of saturnids (no DOI).</li>';
		echo '</ul>';
		
		echo '<li>Specimen links</li>';
		echo '<ul>';
		echo '<li>View a barcode (<a href="record/CALI045-19">CALI045-19</a>) where BOLD has a specimen image but the museum specimen <a href="https://data.nhm.ac.uk/object/06233359-cc67-4c09-b56e-2a1c4d98d0e9/1760005475174">NHMUK013377209</a>(the NHM) does not .</li>';
		echo '<li>View a barcode (<a href="record/GBCM19774-19">GBCM19774-19</a>) where BOLD has no species name nor coordinates, but the same specimen in GBIF <a href="https://www.gbif.org/occurrence/1935845318">1935845318</a> does.</li>';
		echo '</ul>';
		
		echo '<li>Nomenclature</li>';
		echo '<ul>';
		echo '<li><i>Dicrotendipes sinicus</i> had to be published twice, <a href="https://doi.org/10.1111/zsc.12331">doi:10.1111/zsc.12331</a> and <a href="https://doi.org/10.5324/cjcr.v0i34.4079">doi:10.5324/cjcr.v0i34.4079</a></li>';
		echo '<li><i>Congeria</i> species published twice, <a href="https://doi.org/10.1186/1742-9994-10-5">doi:10.1186/1742-9994-10-5</a> and <a href="https://doi.org/10.20302/NC.2023.32.29">doi:10.20302/NC.2023.32.29</a></li>';
		echo '<li><i>Leurus davidwahli</i> is not the species name, it is <li><i>Leurus wahli</i> published in <a href="https://doi.org/10.11646/zootaxa.5529.3.5">doi:10.11646/zootaxa.5529.3.5</a> and named after David B. Wahl</li>';
		
		echo '<li>It looks like the same taxon of <i>Tropiocolotes</i> in Iran has been described using the same name by two separate research groups: <i>Tropiocolotes hormozganensis</i> by ROUNAGHI et al. (<a href="https://biozoojournals.ro/swjhbe/v9n1/02_swjhbe_v9n2_Rounaghi.pdf">https://biozoojournals.ro/swjhbe/v9n1/02_swjhbe_v9n2_Rounaghi.pdf</a>, published July 2018 according to the <a href="https://biozoojournals.ro/swjhbe/v9n1.html">journal website</a>, registered with <a href="https://zoobank.org/urn:lsid:zoobank.org:pub:C49EA333-2BEE-4D8C-85CC-CDAC0AF27902">ZooBank</a>) and RAJABIZADEH et al. (<a href="https://doi.org/10.11646/zootaxa.4388.2.10">doi:10.11646/zootaxa.4388.2.10</a>, published 2018-03-01), see also <a href="http://reptile-database.reptarium.cz/Tropiocolotes/hormozganensis">Reptile Database</a>. ROUNAGHI et al. also published barcode data that their description paper was partly based on: <a href="https://doi.org/10.11646/zootaxa.4303.2.4">doi:10.11646/zootaxa.4303.2.4</a></li>';
		
		echo '</ul>';	
		
		echo '<li>BIN Maps</li>';
		echo '<ul>';
		echo '<li>The BINS for sequences related to (<a href="record/GBMNF4584-22">GBMNF4584-22</a>) 
		form tight phylogenetic and geographic clusters, despite a recent paper concluding that they are all one species (<a href="https://doi.org/10.3897/zookeys.1106.81386">doi:10.3897/zookeys.1106.81386</a>).</li>';
		echo '</ul>';	

		
		echo '</ul>';
	}
	
	echo '</div>';

	html_end();	
}

//----------------------------------------------------------------------------------------
// parse a "green genes-style rank__name string and convert to URL parameters"
function rank_prefix_name_to_url($string)
{
	$url = '?taxonname=' . urlencode($string);
	
	/*
	if (preg_match('/([a-z]+)__([A-Z].*)/', $string, $m))
	{
		$url = '?taxonname=' . urlencode($m[2]) . '&rank=' . urlencode($m[1]);
	}
	else
	{
		// shouldn't happen
		$url = '?taxonname=' . urlencode($string);
	}
	*/
	
	return $url;

}

//----------------------------------------------------------------------------------------
// Find barcode with Genbank accession number and redirect to barcode page
function display_accession($accession)
{
	$barcode = get_barcode_from_accession($accession);
	
	if ($barcode)
	{
		$url = $config['web_server'] . $config['web_root'] . 'record/' . $barcode;
		header('Location: '.$url);
    	exit();
	}
	else
	{
		default_display("Barcode with accession $accession not found");
	}
}

//----------------------------------------------------------------------------------------
function display_barcode($id, $limit = 50)
{
	$doc = get_barcode($id);
	
	if ($doc)
	{	
		$title = sprintf(get_text(['record', 'title']), $doc->processid);
	
		html_start($title);
		
		// side panel
		echo '<div id="panel">
<a href="javascript:close_panel()">╳</a>
<div id="info"></div>
</div>';
		
		echo '<div class="main">';
		
		//print_r($doc);
		
		echo '<h1>' . $title . '</h1>';
		echo '<p>' . get_text(['record', 'lede']) . '</p>';
		
		$keys = array('identification', 'insdc_acs', 'bin_uri', 'museumid', 'datasets', 'voucher_type', 'locality', 'coord', 'coord_source', 'typestatus');
		
		echo '<h3>' . get_text(['record', 'details']) . '</h3>';
		echo '<p>' . get_text(['record', 'details_lede']) . '</p>';

		echo '<dl>';
		foreach ($keys as $key)
		{
			if (isset($doc->{$key}))
			{
				echo '<dt>' .get_text(['record', $key]) . '</dt>';				
				echo '<dd>' . identifier_link($key, $doc->{$key}) . '</dd>';
			}
		}
		echo '</dl>';
		
		if (1)
		{
			if (isset($doc->lineage))
			{
				echo '<h3>' . get_text(['record', 'lineage']) . '</h3>';
				echo '<p>' . get_text(['record', 'lineage_lede']) . '</p>';			
			
				echo '<ul>';
				foreach ($doc->lineage as $taxon)
				{
					echo '<li>';
					echo '<a href="' . rank_prefix_name_to_url($taxon) . '">';
					echo $taxon;
					echo '</a>';
					echo '</li>';
				}
				echo '</ul>';
			}
		}
		else
		{		
			if (isset($doc->lineage))
			{
				echo '<h3>Lineage</h3>';
				echo '<div class="tree">';
				foreach ($doc->lineage as $taxon)
				{
					echo '<ul>';
					echo '<li>' . $taxon;
				}
				foreach ($doc->lineage as $taxon)
				{
					echo '</li></ul>';
				}
				echo '</div>';
			}	
		}
		
		if (isset($doc->nuc))
		{
			echo '<h3>' . get_text(['record', 'nuc']) . '</h3>';
			echo '<p>' . get_text(['record', 'nuc_lede']) . '</p>';
			
			$nuc_formatted = chunk_split($doc->nuc, 60);
			
			echo '<div style="font-family:monospace;white-space:pre-wrap;">';
			echo $nuc_formatted;			
			echo '</div>';		
		}

					
		if (isset($doc->feature))
		{
			echo '<h3>' . get_text(['record', 'map']) . '</h3>';
			echo '<p>' . get_text(['record', 'map_lede']) . '</p>';
			
			echo '<div id="small_map"></div>';
			echo '<script>';
			echo 'create_map(small_map);';
			echo '</script>';	
		
			$geo = new stdclass;
			$geo->type = "FeatureCollection";
			$geo->features = array($doc->feature);
			echo '<script>add_data(' . json_encode($geo) . ');</script>';
		}
		
		
		if (isset($doc->images))
		{
			echo '<h3>' . get_text(['record', 'images']) . '</h3>';
			echo '<p>' . get_text(['record', 'images_lede']) . '</p>';

			echo '<div class="gallery">';
			echo '<ul>';
			foreach ($doc->images as $image)
			{
				echo '<li>';
				echo '<div>' . $image->title . '</div>';
				echo '<img title="' .  $image->title  . '" onclick="show_panel_snippet(&quot;api.php?image=' . urlencode($image->url) . '&format=html&quot;)" ' . image_src_attrs($image) . '>';
				echo '</li>';
			}
			echo '<!-- need this to avoid distorting last image -->
    <li></li>';
			echo '</ul>';
			echo '</div>';
		}
		
		echo '<h3>' . get_text(['record', 'related']) . '</h3>';
		echo '<p>' . get_text(['record', 'related_lede']) . '</p>';
			
	 	echo '<div id="output" class="tree-table"></div>';     
		
		/*
		echo '<h3>Alignment</h3>
	 	<div id="alignment" class="alignment"></div>';  
	 	*/

	 	echo '<div id="bin_map_section">';
	 	echo '<h3>' . get_text(['record', 'bin_map']) . '</h3>';
		echo '<p>' . get_text(['record', 'bin_map_lede']) . '</p>';
		echo '<div id="bin_map"></div>';
		echo '</div>';

	 	echo '<h3>' . get_text(['record', 'tsne']) . '</h3>';
		echo '<p>' . get_text(['record', 'tsne_lede']) . '</p>';
	 	echo '<div id="tsne"></div>';
		
		
		echo '</div> <!-- close main -->';
		
echo '<script>
		function related(id) {
									
			var url = "api.php?barcode=" + id + "&related&tree&limit=' . $limit . '&format=html";
			
			fetch(url).then(
				function(response){
					if (response.status != 200) {
						console.log("Looks like there was a problem. Status Code: " + response.status);
						return;
					}
			
					response.text().then(function(data) {
						document.getElementById("output").innerHTML = data;
					});
				});
		}
		
		function alignment(id) {
									
			var url = "api.php?barcode=" + id + "&alignment&format=html";
			
			fetch(url).then(
				function(response){
					if (response.status != 200) {
						console.log("Looks like there was a problem. Status Code: " + response.status);
						return;
					}
			
					response.text().then(function(data) {
						document.getElementById("alignment").innerHTML = data;
					});
				});
		}
		
		/*
  "background": "#1e1e1e",  // Dark background
  "config": {
    "axis": {
      "domainColor": "#cccccc",
      "tickColor": "#cccccc",
      "labelColor": "#ffffff",
      "titleColor": "#ffffff",
      "gridColor": "#444444"
    },
    "legend": {
      "labelColor": "#ffffff",
      "titleColor": "#ffffff"
    },
    "title": {
      "color": "#ffffff"
    }
  },
  */		

		
		function tsne(id) {
			var url = "api.php?barcode=" + id + "&related&tsne&limit=' . $limit . '";
			
			fetch(url).then(
				function(response){
					if (response.status != 200) {
						console.log("Looks like there was a problem. Status Code: " + response.status);
						return;
					}
			
					response.json().then(function(data) {
					    // based on hint by ChatGPT we can dynanically change colour settings for VegaLite
					    // by getting computed CSS values

					    var background =  getComputedStyle(document.documentElement).getPropertyValue("--vega-background").trim();
					    var axisgrid  =   getComputedStyle(document.documentElement).getPropertyValue("--vega-axis-grid").trim();
					    var axislabel=    getComputedStyle(document.documentElement).getPropertyValue("--vega-axis-label").trim();
					    var axistitle =   getComputedStyle(document.documentElement).getPropertyValue("--vega-axis-title").trim();
					    var legendlabel = getComputedStyle(document.documentElement).getPropertyValue("--vega-legend-label").trim();
					    var legendtitle = getComputedStyle(document.documentElement).getPropertyValue("--vega-legend-title").trim();
					                                   
                        data.background = background;
                        data.config = {};
                        data.config.axis = {};
                        data.config.axis.labelColor = axislabel;
                        data.config.axis.titleColor = axistitle;
                        data.config.axis.gridColor = axisgrid;
 
                        data.config.legend = {};
                        data.config.legend.labelColor = legendlabel;
                        data.config.legend.titleColor = legendtitle;  					
					
					    vegaEmbed("#tsne", data);
					});
				});
		
		/*
			var vegaSpec = {
			  "status": 200,
			  "$schema": "https://vega.github.io/schema/vega-lite/v5.json",
			  "description": "plot",
			  "width":500,
			  "height" : 500,
			  "data": { "url" : "api.php?barcode=" + id + "&related&tsne" },
			  "mark": { "type": "circle", "size" : 200},
			  "encoding": {
				"x": {
					"field": "x",
					"type": "quantitative",
					"axis": {
					 "title": "t-SNE 1"
				   }
				},
				"y": {
					"field": "y",
				   "type": "quantitative",
					"axis": {
					 "title": "t-SNE 2"
				   }
				   
				},
				"color": {"field": "bin", "type": "nominal"},    
				"tooltip": [
				  {"field": "processid", "type": "nominal"},
				  {"field": "bin", "type": "nominal"}
				]    
			  }
			}									
			vegaEmbed("#tsne", vegaSpec);
			*/
		}
		
		
		
		function barcode_map(id) {
			var url = "api.php?barcode=" + id + "&map&limit=' . $limit . '";

			fetch(url).then(function(response) {
				if (response.status != 200) {
					console.log("BIN map load failed. Status: " + response.status);
					document.getElementById("bin_map_section").style.display = "none";
					return;
				}
				response.json().then(function(data) {
					if (!data.features || data.features.length === 0) {
						document.getElementById("bin_map_section").style.display = "none";
						return;
					}
					create_map("bin_map");
					add_bin_map_data(data);
				});
			});
		}

		related("' . urlencode($id) . '");
		//alignment("' . urlencode($id) . '");
		barcode_map("' . urlencode($id) . '");
		tsne ("' . urlencode($id) . '");
	</script>';	
		
		
		html_end();
	}
	else
	{
		default_display("$id not found");
	}
}

//----------------------------------------------------------------------------------------
function make_graph($value_counts)
{
	$graph = array();
	
	$node_lookup = array();

	foreach ($value_counts as $value => $count)
	{
		$items = explode(';', $value);
		
		foreach ($items as $item)
		{
			if (!isset($node_lookup[$item]))
			{
				$node = new stdclass;
				$node->id = count($graph);
				$node->label = $item;
				$node->url = rank_prefix_name_to_url($item);
				$node->edges = array();
				$graph[$node->id] = $node;				
				$node_lookup[$item] = $node->id;
			}
		}
		
		// add edges
		$n = count($items);
		for ($i = 1; $i < $n; $i++)
		{
			$source = $node_lookup[$items[$i-1]];
			$target = $node_lookup[$items[$i]];
			
			if (!isset($graph[$source]->edges[$source]))
			{
				$graph[$source]->edges[$source] = array();
			}
			if (!in_array($target, $graph[$source]->edges[$source]))
			{
				$graph[$source]->edges[$source][] = $target;
			}
		}
		
		// set properties of leaf for this path
		$leaf_index = $node_lookup[$items[$n - 1]];
		$graph[$leaf_index]->count = $count;
	}

	/*
	echo '<pre>';
	print_r($graph);
	echo '</pre>';
	*/
	
	// output as DOT
	
	$dot = "graph {\n";
	$dot .= "rankdir=LR\n";
	
	foreach ($graph as $node)
	{
		$label = $node->label;
			
		$dot .= 'node [fontsize="10",';
		
		if (isset($node->count))
		{
			$label .= ' (' . $node->count . ')';
			
			$dot .= 'fillcolor="yellow", style="filled", ';
		}
		else
		{
			$dot .= 'fillcolor="white",style="filled", ';
		}
		
		
		$dot .= 'label="' . addslashes($label) . '"';
		
		if (isset($node->url))
		{
			$dot .= ', URL="' . $node->url . '"';
		}
		
		$dot .= '] ' . $node->id . ";\n";
	}
		
	foreach ($graph as $node)
	{
		foreach ($node->edges as $source => $targets)
		{
			foreach ($targets as $target)
			{
				$dot .= $source . ' -- ' . $target . ";\n";
			}
		}
	}
	
	$dot .= "}\n";
	
	return $dot;
}

//----------------------------------------------------------------------------------------
function display_bin ($id, $limit = 100)
{
	$doc = get_bin($id, $limit);
	
	if ($doc)
	{
		$title = sprintf(get_text(['bin', 'title']), $doc->bin_uri);
	
		html_start($title);
				
		// side panel
		echo '<div id="panel">
<a href="javascript:close_panel()">╳</a>
<div id="info"></div>
</div>';
		
		echo '<div class="main">';
		
		echo '<h1>' . $title . '</h1>';
		echo '<p>' . get_text(['bin', 'lede']) . '</p>';
		
		if (isset($doc->geo))
		{
			echo '<h2>' . get_text(['bin','map']) . '</h2>';
			echo '<p>' . get_text(['bin','map_lede']) . '</p>';
				
			echo '<div id="small_map"></div>';
			echo '<script>';
			echo 'create_map(small_map);';
			echo '</script>';	

			echo '<script>add_data(' . json_encode($doc->geo) . ');</script>';
		}
		
		if (isset($doc->aggregations))
		{
			foreach ($doc->aggregations as $key => $value_counts)
			{				
				switch ($key)
				{
					case 'lineage':		
						echo '<h3>' . get_text(['bin', $key]) . '</h3>';
						echo '<p>' . get_text(['bin', $key . '_lede']) . '</p>';

						$dot = make_graph($value_counts);	
						echo "<!-- \n";
						echo $dot;
						echo "-->\n";
						echo '<div id="dot" data-dot="' . urlencode($dot) . '" >';
						echo '<div id="dot-image"></div>';
						echo '</div>';
						break;						
						
					default:
						echo '<h3>' . get_text(['bin', $key]) . '</h3>';
						echo '<p>' . get_text(['bin', $key . '_lede']) . '</p>';

						echo '<dl>';
						foreach ($value_counts as $value => $count)
						{
							echo '<dt>' . $value  . '</dt>';
							echo '<dd>' . $count . '</dd>';
						}
						echo '</dl>';
						break;
				}
			}
		}
		
		if (isset($doc->collections))
		{
			foreach ($doc->collections as $key => $values)
			{
				echo '<h3>' . get_text(['bin', $key]) . '</h3>';
				echo '<p>' . get_text(['bin', $key . '_lede']) . '</p>';

				echo '<ul class="column_list">';
				foreach ($values as $value)
				{
					echo '<li>';
					echo identifier_panel_link($key, $value);
					echo '</li>';
				}
				echo '</ul>';
			}
		}
		
		echo '<h3>' . get_text(['bin', 'images']) . '</h3>';
		echo '<p>' . get_text(['bin', 'images_lede']) . '</p>';

		echo '<div class="gallery">
		<ul id="bin_gallery"></ul>
		</div>';
		
	 	echo '<h3>' . get_text(['record', 'tsne']) . '</h3>';
		echo '<p>' . get_text(['record', 'tsne_lede']) . '</p>';
	 	echo '<div id="tsne"></div>';		
		
		echo '</div> <!-- main -->';
		echo '</div> <!-- content -->';	
		
		echo '<script type="text/javascript" src="js/viz.js"></script>';
		
		echo '<script>
			var dot_element = document.getElementById("dot");
			if (dot_element) {
				var dot = decodeURIComponent(dot_element.dataset.dot).replace(/\+/g, " ");
				var graph = Viz(dot, "svg", "dot");
				document.getElementById("dot-image").innerHTML = graph;
			}
		
		function tsne(id) {
			var url = "api.php?bin=" + id + "&tsne&limit=' . $limit . '";
			
			fetch(url).then(
				function(response){
					if (response.status != 200) {
						console.log("Looks like there was a problem. Status Code: " + response.status);
						return;
					}
			
					response.json().then(function(data) {
					    // based on hint by ChatGPT we can dynanically change colour settings for VegaLite
					    // by getting computed CSS values

					    var background =  getComputedStyle(document.documentElement).getPropertyValue("--vega-background").trim();
					    var axisgrid  =   getComputedStyle(document.documentElement).getPropertyValue("--vega-axis-grid").trim();
					    var axislabel=    getComputedStyle(document.documentElement).getPropertyValue("--vega-axis-label").trim();
					    var axistitle =   getComputedStyle(document.documentElement).getPropertyValue("--vega-axis-title").trim();
					    var legendlabel = getComputedStyle(document.documentElement).getPropertyValue("--vega-legend-label").trim();
					    var legendtitle = getComputedStyle(document.documentElement).getPropertyValue("--vega-legend-title").trim();
					                                   
                        data.background = background;
                        data.config = {};
                        data.config.axis = {};
                        data.config.axis.labelColor = axislabel;
                        data.config.axis.titleColor = axistitle;
                        data.config.axis.gridColor = axisgrid;
 
                        data.config.legend = {};
                        data.config.legend.labelColor = legendlabel;
                        data.config.legend.titleColor = legendtitle;  					
					
					    vegaEmbed("#tsne", data);
					});
				});	
			}
			
			tsne ("' . urlencode($id) . '");

		load_gallery("bin_gallery", "api.php?bin=' . rawurlencode($id) . '&images", 1, 48);
		</script>
		';

		
		html_end();			
	}
	else
	{
		default_display("$id not found");
	}
	

}

//----------------------------------------------------------------------------------------
function display_map ($filter = "")
{
	html_start();
	
	require_once (dirname(__FILE__) . '/treemap.inc.php');

	echo '<div class="main_with_map">';
	echo '<div id="map"></div>';
	echo '</div>';

	echo '<div class="side side-treemap">
				<div id="treemap-path"></div>
				<div id="treemap"></div>
				<div id="maphits"></div>
			</div>';		
 		
	echo '<script>
			create_large_map("map", true, "' . $filter . '");';
			
	// if the filter includes a taxon then start the treemap there
	$filters = parse_filter_url_parameter($filter);
	$taxon = isset($filters['taxon']) ? get_taxon_from_name($filters['taxon']) : null;
	
	echo 'treemap_start(' . json_encode($taxon ? $taxon->id : '0') . ');';

	if ($filter !== '')
	{
		$extent = get_filter_spatial_extent($filter);
		if ($extent)
		{
			echo 'map_fit_bounds(' . json_encode($extent) . ');';
		}
	}

	echo '</script>';

	html_end();
}


//----------------------------------------------------------------------------------------
function display_taxonomy ($taxid = 713, $k = 40)
{
	global $config;
	
	// we need id and name
	$taxon_obj = get_taxon_from_taxid($taxid);

	html_start();
	
	echo '<script>
	var curnode_id = \'' . $taxon_obj->id . '\';	
	</script>';

	echo '<div class="content">';
	
	echo '<div class="tree">';
	echo get_taxonomy_subtree($taxon_obj->id, $k);
	echo '</div>';
	
	echo '<div class="taxonomy">';
	
	echo '<h2 id="taxon_name"></h2>';
	echo '<div id="taxon_link"></div>';
	echo '<div id="taxon_info"></div>';
	
	echo '<h3>' . get_text(['taxonomy', 'map']) . '</h3>';
	echo '<p>'. get_text(['taxonomy', 'map_lede']) . '</p>';
	echo '<div id="filtered_map"></div>';
		
	echo '</div>'; // taxonomy
	
	echo '</div>'; // content
	
	echo '<script>
	
	// call this to reload page with a new taxon as the focus when user double clicks 
	// on a name
	function taxon_focus(id) {
		window.location.href = "taxon/id/" + id;
	}

	function taxon_info(id) {
		// toggle selection of node in tree
		document.getElementById("node" + curnode_id).classList.remove("active");	
		curnode_id = id;
		document.getElementById("node" + curnode_id).classList.add("active");	

		// display info on taxon
		document.getElementById("taxon_name").innerHTML = "";
		document.getElementById("taxon_link").innerHTML = "";
		document.getElementById("taxon_info").innerHTML = "";
		
		// remove data from map
		map_remove_data_layer(dataLayer);
		
		var url = "api.php?taxonid=" + id;
		
		fetch(url).then(
			function(response){
				if (response.status != 200) {
					console.log("Looks like there was a problem. Status Code: " + response.status);
					document.getElementById("info").innerHTML = "404";
					return;
				}
				
				response.json().then(function(data) {					
					//var html = JSON.stringify(data);
					
					var name = data.name; // consider how to format this
					document.getElementById("taxon_name").innerHTML = name;
					
					if (name.match(/BOLD/)) {
						var html = "<a href=\"bin/" + name + "\">" + name + "</a>";
						document.getElementById("taxon_link").innerHTML = html;
					}
					
					// map
					map_add_data_layer( "taxon:" + encodeURIComponent(data.name));
					
					if (data.spatialCoverage) {					
						console.log("spatialCoverage=" + JSON.stringify(data.spatialCoverage));
						map_fit_bounds(data.spatialCoverage);
					} else {
						map_fit_bounds({"type":"Polygon","coordinates":[[[-180,90],[180,90],[180,-90],[-180,-90],[-180,90]]]});
					}
					
				});
				
		});
		
		
		/*
		// wiki-based information
		
		// BOLD taxonomy to Wikipedia via Wikidata
		var sparql = `SELECT *
WHERE
{
  ?item wdt:P3606 "` + id + `" .
  ?wikipedia_en schema:about ?item .
  ?wikipedia_en schema:isPartOf <https://en.wikipedia.org/> .
  BIND( REPLACE( STR(?wikipedia_en),"https://en.wikipedia.org/wiki/","" ) AS ?enwiki) .
  OPTIONAL {
     ?wikipedia_zh schema:about ?item .
     ?wikipedia_zh schema:isPartOf <https://zh.wikipedia.org/> .
     BIND( REPLACE( STR(?wikipedia_zh),"https://zh.wikipedia.org/wiki/","" ) AS ?zhwiki) .  
  }
}`;
		
		url = "https://query.wikidata.org/bigdata/namespace/wdq/sparql?query=" + encodeURIComponent(sparql);
		
		fetch(url, {
			method: "GET",
    		headers: {
        	"Accept": "application/json",
    		}		
		}).then(
			function(response){
				if (response.status != 200) {
					console.log("Looks like there was a problem. Status Code: " + response.status);
					document.getElementById("taxon_info").innerHTML = "404";
					return;
				}
				
				response.json().then(function(data) {
					
					if (data.results.bindings) {
					
					    var wiki = { 
					    	dbpedia: null, // slug for DBPedia
					    	wikipedia: {} // details of wiki pages
					    };
					    					    
					    //alert(JSON.stringify(data.results.bindings[0], null, 2));
					    
					    for (var i in data.results.bindings[0]) {
					    
					       if (data.results.bindings[0]["wikipedia_en"]) {
					          wiki.wikipedia["en"] = {
					             page: data.results.bindings[0]["wikipedia_en"].value,
					             wiki: "Wikipedia"
					          }
					       }

					       if (data.results.bindings[0]["wikipedia_zh"]) {
					           wiki.wikipedia["zh"] = {
					             page: data.results.bindings[0]["wikipedia_zh"].value,
					             wiki: "维基百科"
					          }
					       }

                           // DBPedia resource is en_wiki slug
					       if (data.results.bindings[0]["enwiki"]) {
					          wiki.dbpedia = data.results.bindings[0]["enwiki"].value;
					       }
					    
					    }
						
						// get summary from dbpedia
						var language = "' . $config['lang'] . '";
						if (!wiki.wikipedia[language]) {
						    language = "en";
						}
						
						//alert(JSON.stringify(wiki, null, 2));
						
						//alert(language);
						
						dbpedia_summary(wiki,language, "taxon_info");
					}
					
				});
				
		});
		*/
		
	}
	
	function dbpedia_summary(wiki, language, element_id) {
	
		//alert(JSON.stringify(wiki));
	
		var url = "dbpedia_proxy.php?query=" + encodeURIComponent("DESCRIBE <http://dbpedia.org/resource/" + wiki.dbpedia + ">");
		
		fetch(url).then(
			function(response){
				if (response.status != 200) {
					console.log("Looks like there was a problem. Status Code: " + response.status);
					document.getElementById(element_id).innerHTML = "404";
					return;
				}
				
				response.json().then(function(data) {
				
					//alert(JSON.stringify(data));
					
					var html = "";
					for (var i in data) {
						if (data[i]["http://www.w3.org/2000/01/rdf-schema#comment"]) {	
							for (var j in data[i]["http://www.w3.org/2000/01/rdf-schema#comment"])	{	  			
								if (data[i]["http://www.w3.org/2000/01/rdf-schema#comment"][j].lang == language) {
									html = 
									data[i]["http://www.w3.org/2000/01/rdf-schema#comment"][j].value 
									+ " " 
									+ "(<a href=\"" + wiki.wikipedia[language].page + "\" target=\"_new\">" + wiki.wikipedia[language].wiki + "</a>)"
									;
								}
							}
						}
					}
					//alert(html);
					if (html != "") {
					 document.getElementById(element_id).innerHTML = html;
					}
					
				});
				
		});
	}	
	
	create_large_map("filtered_map", false);
	
	// information 
	taxon_info(curnode_id);
	
	</script>';
	

	html_end();		
}	


//----------------------------------------------------------------------------------------
function display_blast()
{
	$title = get_text(['blast', 'title']);

	html_start($title);
	
		
		// side panel
		echo '<div id="panel">
<a href="javascript:close_panel()">╳</a>
<div id="info"></div>
</div>';

	echo '<div class="main">';
	
	echo '<h1>' . $title . '</h1>';
	echo '<p>' . get_text(['blast', 'lede']) . '</p>';
	
	echo '
	<div>
		<p>' . get_text(['blast', 'instruction']) . '</p>
		<textarea id="sequence">
  1 accttatatc taatgttcgg tgcatgagca ggtatagtag gtaccgcact tagaatatta
 61 attcgagttg aactaggtca accaggatca cttattggtg atgaccaaat ttataatgta
121 gtagtaacag ctcatgcttt cgtaataatt ttttttatag taataccaat tataattgga
181 ggatttggaa attgattagt tcctttaata ttaggagcac ctgatatagc tttcccacgt
241 ttaaataata tgagattttg actattacct ccatcattaa ctctactttt agcaagaaga
301 ttagtagaaa gaggagcagg aactggatga acagtttacc cacctttagc aggagctatt
361 gctcacgcag gaggatcggt ggatttaaca attttttcat tacacctagc aggtgtatct
421 tctattttag gagcaatcaa ttttattact acagtaatta atataaagtc cccaggaata
481 aagttagacc aattaccact atttgtatga gcagtagtaa ttactgcagt attactatta
541 ttatccttac cagtgttagc tggtgctatt acaatattat taactgatcg aaatattaat
601 acatcatttt ttgatccagc aggaggagga gatcctattt tatatcaaca tctattt    	
</textarea>
     </div>';
     
     echo '<div class="spacer"></div>';
     
echo '<div>
     	<button onclick="blast()">' . get_text(['blast', 'search']) . '</button>
     </div>';
     
     echo '<h2>' . get_text(['blast', 'results']) . '</h2>';
     
	echo '<div id="output" class="tree-table"></div>';     

	echo '</div>';
	
	
echo '<script>
		function blast() {
			document.getElementById("output").innerHTML	= "<progress></progress>";
								
			var sequence = document.getElementById("sequence").value;
			
			var doc = {};
			doc.sequence = sequence;
									
			var url = "api.php?tree&format=html";
			
			fetch(url, {
				method: "post",
				body: JSON.stringify(doc)
			}).then(
				function(response){
					if (response.status != 200) {
						console.log("Looks like there was a problem. Status Code: " + response.status);
						return;
					}
			
					response.text().then(function(data) {
						document.getElementById("output").innerHTML = data;
					});
				});
		}
	</script>';	

	html_end();		
}	


//----------------------------------------------------------------------------------------
// Dataset
function display_recordset($id)
{
	$doc = get_recordset($id);
	
	if ($doc)
	{	
		$title = sprintf(get_text(['recordset', 'title']), $doc->id);
		
		$filter = 'recordset:' . $id;
	
		html_start($title);
		
		// side panel
		echo '<div id="panel">
<a href="javascript:close_panel()">╳</a>
<div id="info"></div>
</div>';
		
		echo '<div class="main">';
		
		echo '<h1>' . $title . '</h1>';

		echo '<p>' . get_text(['recordset', 'lede']) . '</p>';		
		
		// citations: works that cite this dataset (dataset_citation + work_csl)
		$works = get_recordset_citation_works($id);
		if (count($works) > 0)
		{
			echo '<h2>' . get_text(['recordset', 'citations']) . '</h2>';
			echo '<p>' . sprintf(get_text(['recordset', 'citations_lede']), count($works)) . '</p>';

			// formatted references for works we have CSL-JSON for
			$bibliography = format_citation_bibliography($works, 'apa');
			echo $bibliography;

			// bare identifier links for works without CSL yet, or for all works if we
			// couldn't format them
			$without_csl = array_filter($works, function ($w) use ($bibliography) { 
				return $w['csl'] === null || $bibliography == ''; 
			});
			if (count($without_csl) > 0)
			{
				echo '<ul class="citations">';
				foreach ($without_csl as $w)
				{
					$c = $w['link'];
					if ($c)
					{
						echo '<li><a href="' . htmlspecialchars($c['href']) . '" target="_blank" rel="noopener">'
							. htmlspecialchars($c['label']) . '</a></li>';
					}
				}
				echo '</ul>';
			}
		}

		// map
		echo '<h2>'. get_text(['recordset', 'map']) . '</h2>';
		echo '<p>'. get_text(['recordset', 'map_lede']) . '</p>';
		
		echo '<p><a href="map/filter=' . $filter . '" target="_new">' . get_text(['recordset', 'map_big']) . '</a></p>';

		echo '<div id="filtered_map"></div>';
		
		// images
		echo '<h2>'. get_text(['recordset', 'images']) . '</h2>';
		echo '<p>'. get_text(['recordset', 'images_lede']) . '</p>';		

		echo '<div class="gallery">
		<ul id="rs_gallery"></ul>
		</div>';


		// barcodes


		echo '</div>';
		
		
		
	echo '<script>
			create_large_map("filtered_map", false, "' . $filter . '");';
			
	if (isset($doc->spatialCoverage))
	{
		echo 'map_fit_bounds(' . json_encode($doc->spatialCoverage) . ');';
	}
	
	echo 'load_gallery("rs_gallery", "api.php?recordset=' . $id . '&images", 1, 48);';
	
	echo '</script>';
		
		
		// scripts to support paginated browsing....
		
		html_end();
	}
	else
	{
		default_display("$id not found");
	}
}

//----------------------------------------------------------------------------------------
// Home page, or badness happened
function display_api()
{
	global $config;
	
	html_start();

	echo '<div class="main">';
	
	echo '<h1>API</h1>';
	
	echo '<p>Documentation of the API (a work in progress)</p>';
	
	echo '<h2>Get one barcode: api.php?barcode=&lt;processid&gt;</h2>';
	
	echo '<p>Return information for an individual barcode. 
	Each barcode is identified by a unique <b>processid</b>.</p>';
	
	echo '<p><b>Example:</b> <a href="' . $config['web_server'] . $config['web_root'] . 'api.php?record=SSDA1071-07" target="_new">api.php?record=SSDA1071-07</a></p>';
	
	echo '<p>A single barcode has a unique <code>processid</code>, it may also be assigned to a BIN, and
	have a taxonmic identification. The <code>lineage</code> lists the taxonomic classifcation of
	the barcode. The barcode itself is represented as a nucleotide sequence <code>nuc</code> and a vector (<code>embedding</code>)
	of frequencies of the 1024 possible 5-mers for a DNA sequence (e.g., "AAAAA", "AAAAC", "AAAAG", etc.)
	This vector is used to compare the similarity of barcodes. the barcode may also have information 
	on where it	occurs, and a list of datasets that it belongs too.</p>';
	
	echo '<div style="font-family:monospace;white-space:pre-wrap;width=80%;overflow-x:auto;">
{
  "processid": "SSDA1071-07",
  "identification": "Gonimbrasia anthina",
  "lineage": [
    "k__Animalia",
    "p__Arthropoda",
    "c__Insecta",
    "o__Lepidoptera",
    "f__Saturniidae",
    "sf__Saturniinae",
    "t__Bunaeini",
    "g__Gonimbrasia",
    "s__Gonimbrasia anthina"
  ],
  "marker_code": "COI-5P",
  "embedding": "[0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0.003773585,0.00754717,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0.00754717,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0.003773585,0,0,0.003773585,0.00754717,0.003773585,0.003773585,0.00754717,0,0,0,0,0.003773585,0,0,0,0.003773585,0.00754717,0.011320755,0.011320755,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0.003773585,0,0,0.003773585,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0.003773585,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0.003773585,0,0.003773585,0.003773585,0,0.003773585,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0.003773585,0,0,0.003773585,0.003773585,0,0.00754717,0.01509434,0,0.003773585,0,0.003773585,0.003773585,0.003773585,0,0.003773585,0.00754717,0,0,0.00754717,0.003773585,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0.011320755,0.003773585,0.00754717,0.011320755,0,0.003773585,0.003773585,0,0.003773585,0,0.00754717,0.003773585,0.00754717,0,0.003773585,0.00754717,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0.00754717,0.003773585,0.003773585,0.003773585,0,0,0,0,0,0,0.003773585,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.00754717,0,0,0,0,0,0,0.003773585,0,0,0.003773585,0,0,0,0,0,0.00754717,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0.003773585,0,0.00754717,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.00754717,0,0,0,0,0.003773585,0.003773585,0,0.00754717,0,0,0,0.00754717,0,0,0,0.00754717,0,0,0,0.003773585,0.00754717,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0.00754717,0.003773585,0,0,0,0,0,0,0,0.00754717,0,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0.00754717,0.00754717,0.00754717,0.003773585,0,0,0,0,0,0,0.003773585,0.003773585,0,0.003773585,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0.003773585,0.003773585,0,0,0.003773585,0,0.003773585,0,0.003773585,0.011320755,0,0,0.02264151,0,0,0,0,0,0.003773585,0,0.003773585,0,0,0,0,0.003773585,0,0,0,0.003773585,0,0,0,0,0,0,0.003773585,0.00754717,0,0,0,0,0,0,0.003773585,0.018867925,0.003773585,0.003773585,0,0,0,0.003773585,0,0,0,0,0,0.018867925,0,0.003773585,0.003773585,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0.003773585,0,0.003773585,0,0,0,0,0,0,0,0,0.003773585,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0.00754717,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0.00754717,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.011320755,0,0.003773585,0.003773585,0,0,0,0,0.003773585,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0.003773585,0,0.018867925,0,0.003773585,0,0,0,0,0.00754717,0,0.01509434,0,0,0.00754717,0,0,0,0.003773585,0.003773585,0.003773585,0,0,0.003773585,0,0,0,0.003773585,0,0,0.003773585,0,0,0,0.00754717,0,0,0,0,0.01509434,0,0,0,0,0,0,0.003773585,0.011320755,0,0,0.00754717,0.003773585,0.003773585,0,0,0.003773585,0,0.00754717,0,0.00754717,0.003773585,0.00754717,0.018867925]",
  "nuc": "--------------------------------------TGGGAACTTCTATAAGCCTATTAATTCGAATAGAATTAGGAACTCCTGGATATTTAATTGGAAATGATCAAATTTATAATACTATCGTAACAGCTCACGCTTTTATTATAATTTTTTTCATAGTTATACCTATTATAATTGGAGGATTTGGAAATTGATTAATTCCATTAATATTAGGAGCACCAGATATAGCTTTCCCCCGAATAAATAATATAAGTTTTTGATTATTACCCCCTTCTTTAACTCTTTTAATTTTTGGAAGTATTGTT---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------",
  "nuc_basecount": 269,
  "datasets": [
    "DS-GOMIM01",
    "DS-BLDSAT",
    "DS-ALLSAT",
    "DS-SATBUN02",
    "DS-SATYP1"
  ],
  "feature": {
    "type": "Feature",
    "geometry": {
      "type": "Point",
      "coordinates": [
        12.948474,
        6.2941685
      ]
    },
    "properties": {
      "name": "SSDA1071-07",
      "identification": "Gonimbrasia anthina"
    }
  },
  "status": 200
}	

</div>';

	echo '<h3>Get related sequences: api.php?barcode=&lt;processid&gt;&related</h3>';
	
	echo '<p>If you add the <b>&related</b> parameter the API will return most similar 
	sequences to the barcode. By default you will get the first 100 sequences. You can 
	set the <b>&limit</b> parameter to say how many sequences you want.</p>';
	
	echo '<p>"Related" is measured using the similarity of the <i>k</i>-mer vectors for the sequences.</p>';
	
	echo '<p><b>Example:</b> <a href="' . $config['web_server'] . $config['web_root'] . 'api.php?record=SSDA1071-07&related&limit=10" target="_new">api.php?record=SSDA1071-07&related&limit=10</a></p>';

	echo '<h2>Get a BIN: api.php?bin=&lt;bin_uri&gt;</h2>';
	
	echo '<p>Return a list of all the barcodes in the same BIN.</p>';
	
	echo '<p><b>Example:</b> <a href="' . $config['web_server'] . $config['web_root'] . 'api.php?bin=' . urlencode('BOLD:AAC2863') . '" target="_new">api.php?bin=' . urlencode('BOLD:AAC2863') . '</a></p>';

	echo '<h2>Return sequences from a BIN in FASTA format.</h2>';
	
	echo '<p><b>Example:</b> <a href="' . $config['web_server'] . $config['web_root'] . 'api.php?bin=' . urlencode('BOLD:AAC2863') . '&format=fasta" target="_new">api.php?bin=' . urlencode('BOLD:AAC2863') . '&amp;format-fasta</a></p>';
	
	echo '<p>By default only the first 100 sequences are returned, you can set your own limit using the <code>&amp;limit</code> parameter.</p>';
	
	echo '</div>';

	html_end();
}

//----------------------------------------------------------------------------------------
// Labs: projects that aren't ready for prime time. Linked from the main
// navbar in place of the old "API" link.
function display_labs()
{
	html_start('Labs');

	echo '<div class="main">';

	echo '<h1>Labs</h1>';
	echo '<p>Experimental features and works-in-progress. These are rough around the edges but usable.</p>';

	echo '<ul>';

	echo '<li><h3><a href="api">API</a></h3>';
	echo '<p>A JSON API for barcodes, BINs, recordsets, taxonomy, and geographic extents. Supports BLAST-style sequence search via POST.</p></li>';

	echo '<li><h3><a href="geo.php">Geographic hulls</a></h3>';
	echo '<p>Alpha-shape-style polygons around all barcode points in a country, drilling down through province, region, sector, and site. Inspired by Flickr&rsquo;s <a href="https://code.flickr.net/2008/10/30/the-shape-of-alpha/" target="_new"><i>The Shape of Alpha</i></a>.</p></li>';

	echo '</ul>';

	echo '</div>';

	html_end();
}

//----------------------------------------------------------------------------------------
function main()
{
	global $config;
	
	$handled = false;
	
	// If no query parameters 
	if (count($_GET) == 0)
	{
		default_display();
		exit(0);
	}
	
	// Error message
	if (isset($_GET['error']))
	{	
		$error_msg = $_GET['error'];		
		default_display($error_msg);
		exit(0);			
	}	
		
	$limit = 50; // arbitrary limit on some queries
	
	// be flexible in input, either processid, barcode, or record
	if (!$handled)
	{		
		$barcode = '';
		if (isset($_GET['record']))
		{	
			$barcode = $_GET['record']; // consistent with https://portal.boldsystems.org
		} 
		elseif (isset($_GET['barcode']))
		{
			$barcode = $_GET['barcode'];
		}	
		elseif (isset($_GET['processid'])) 
		{
			$barcode = $_GET['processid'];
		}	
		
		if ($barcode != '')	
		{			
			if (!$handled)
			{
				display_barcode($barcode, $limit);
				$handled = true;
			}			
		}

	}	
	
	// handle GenBank accession (we redirect to barcode)
	if (!$handled)
	{		
		$accession = '';
		if (isset($_GET['insdc']))
		{	
			$accession = $_GET['insdc']; 
		} 
		
		if ($accession != '')	
		{			
			if (!$handled)
			{
				display_accession($accession, $limit);
				$handled = true;
			}			
		}
	}	
	
	// be flexible in name of bin parameter
	if (!$handled)
	{
		$bin = '';		
		if (isset($_GET['bin'])) // consistent with https://portal.boldsystems.org
		{	
			$bin = $_GET['bin'];
		}
		if (isset($_GET['bin_uri']))
		{	
			$bin = $_GET['bin_uri'];
		}
		
		if ($bin != '')
		{
			if (!$handled)
			{
				display_bin($bin, $limit);
				$handled = true;
			}			
		}
		
	}
	
	if (!$handled)
	{
		if (isset($_GET['taxonid']))
		{
			$taxonid = $_GET['taxonid'];
							
			display_taxonomy($taxonid, 20);
			$handled = true;
		
		}
	}
	
	if (!$handled)
	{
		if (isset($_GET['taxonname']))
		{
			$name = $_GET['taxonname'];
			$rank = '';
			if (isset($_GET['rank']))
			{
				$rank = $_GET['rank'];
			}
			
			$taxon = get_taxon_from_name($name, $rank);
			
			if ($taxon)
			{							
				display_taxonomy($taxon->id, 20);
			}
			else
			{
				// Oops
				// bounce
				header('Location: ?error=Taxon "' . $name . '" not found' . "\n\n");
				exit(0);
			}
			$handled = true;
		
		}
	}
	
	if (!$handled)
	{
		if (isset($_GET['recordset']))
		{
			$recordset = $_GET['recordset'];
			display_recordset($recordset);
			$handled = true;		
		}
	}
	
	if (!$handled)
	{
		if (isset($_GET['map']))
		{
			// any other parameters?
			$filter = "";
			if (isset($_GET['filter']))
			{	
				$filter = $_GET['filter'];
			}
						
			display_map($filter);
			$handled = true;
		
		}
	}
	
	if (!$handled)
	{
		if (isset($_GET['blast']))
		{
			display_blast();
			$handled = true;
		
		}
	}
	
	if (!$handled)
	{
		if (isset($_GET['labs']))
		{
			display_labs();
			$handled = true;
		}
	}

	if (!$handled)
	{
		if (isset($_GET['api']))
		{
			display_api();
			$handled = true;

		}
	}
	
	if (!$handled)
	{
		if (isset($_GET['lang']))
		{
			$lang = $_GET['lang'];
			if (in_array($lang, $config['languages']))
			{
				set_language($lang);
			}		
		}
	}
	
	
	if (!$handled)
	{
		default_display();
	}

}

main();

?>
