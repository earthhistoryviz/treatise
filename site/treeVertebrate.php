<?php
/*
 * Vertebrate Tree of Life, shown by tree.php on the vertebrate subsite only.
 * Image: multi-site/vertebrate/vertebrate_tree.png (1392 x 2153 px).
 * Cream boxes = compiled (clickable), grey boxes = not compiled yet (no link), as on the invertebrate tree.
 * When a group gets its own subsite (e.g. reptilia.treatise.geolex.org), change that box's href.
 */
include_once("multiSiteHelper.php");
?>
    <div class="map-container">
      <img src="<?= htmlspecialchars(getSiteAssetUrl("vertebrate_tree.png")) ?>" alt="Vertebrate Tree of Life" width="1392" height="2153" usemap="#Map" id="treeImage"/>
      <div id="hoverBox" class="highlight"></div>
    </div>

    <map name="Map">
      <area shape="rect" coords="31,670,190,710" href="https://vertebrate.treatise.geolex.org/" alt="Vertebrates" title="Vertebrates" data-coords="31,670,190,710">
      <area shape="rect" coords="442,173,566,213" href="https://vertebrate.treatise.geolex.org/" alt="FISHES" title="FISHES" data-coords="442,173,566,213">
      <area shape="rect" coords="442,403,795,443" href="https://vertebrate.treatise.geolex.org/" alt="AMPHIBIANS &amp; EARLY TETRAPODS" title="AMPHIBIANS &amp; EARLY TETRAPODS" data-coords="442,403,795,443">
      <area shape="rect" coords="442,703,586,743" href="https://vertebrate.treatise.geolex.org/" alt="REPTILES" title="REPTILES" data-coords="442,703,586,743">
      <area shape="rect" coords="442,1583,709,1623" href="https://vertebrate.treatise.geolex.org/" alt="MAMMALS &amp; RELATIVES" title="MAMMALS &amp; RELATIVES" data-coords="442,1583,709,1623">
      <area shape="rect" coords="848,313,1094,353" href="https://vertebrate.treatise.geolex.org/" alt="LOBE-FINNED FISHES" title="LOBE-FINNED FISHES" data-coords="848,313,1094,353">
      <area shape="rect" coords="848,493,1065,533" href="https://vertebrate.treatise.geolex.org/" alt="MARINE REPTILES" title="MARINE REPTILES" data-coords="848,493,1065,533">
      <area shape="rect" coords="848,563,1010,603" href="https://vertebrate.treatise.geolex.org/" alt="DINOSAURS" title="DINOSAURS" data-coords="848,563,1010,603">
      <area shape="rect" coords="848,633,1023,673" href="https://vertebrate.treatise.geolex.org/" alt="PTEROSAURS" title="PTEROSAURS" data-coords="848,633,1023,673">
      <area shape="rect" coords="848,703,986,743" href="https://vertebrate.treatise.geolex.org/" alt="TURTLES" title="TURTLES" data-coords="848,703,986,743">
      <area shape="rect" coords="848,773,1133,813" href="https://vertebrate.treatise.geolex.org/" alt="CROCODILES &amp; RELATIVES" title="CROCODILES &amp; RELATIVES" data-coords="848,773,1133,813">
      <area shape="rect" coords="848,843,1165,883" href="https://vertebrate.treatise.geolex.org/" alt="LIZARDS, SNAKES &amp; TUATARA" title="LIZARDS, SNAKES &amp; TUATARA" data-coords="848,843,1165,883">
      <area shape="rect" coords="848,913,1278,953" href="https://vertebrate.treatise.geolex.org/" alt="EARLY REPTILES &amp; ARCHOSAUR RELATIVES" title="EARLY REPTILES &amp; ARCHOSAUR RELATIVES" data-coords="848,913,1278,953">
      <area shape="rect" coords="848,1093,1362,1133" href="https://vertebrate.treatise.geolex.org/" alt="NON-MAMMALIAN SYNAPSIDS (mammal-like reptiles)" title="NON-MAMMALIAN SYNAPSIDS (mammal-like reptiles)" data-coords="848,1093,1362,1133">
      <area shape="rect" coords="848,1163,1200,1203" href="https://vertebrate.treatise.geolex.org/" alt="EARLY MAMMALS &amp; MONOTREMES" title="EARLY MAMMALS &amp; MONOTREMES" data-coords="848,1163,1200,1203">
      <area shape="rect" coords="848,1233,1095,1273" href="https://vertebrate.treatise.geolex.org/" alt="MULTITUBERCULATES" title="MULTITUBERCULATES" data-coords="848,1233,1095,1273">
    </map>
