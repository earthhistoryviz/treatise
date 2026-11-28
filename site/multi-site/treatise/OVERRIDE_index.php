<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fossil Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" type="text/css" href="style.css"/>
</head>
<style>
  /* .map-container {
    display: flex;
    justify-content: center;
    align-items: center; 
    width: 100%; 
    margin-top: 20px; 
  } */
  .map-container {
    position: relative;
    display: inline-block;
    transform: scale(0.8);
    margin: 0 auto; /* centers it */
    left: 50%;
    transform: translateX(-50%) scale(0.8); /* perfect centering */
  }


  .map-wrapper {
    transform: scale(0.8); 
    transform-origin: top center;
  }

  .highlight {
    border: 4px solid gold;
    position: absolute;
    pointer-events: none;
    display: none;
  }
</style>
<body>
  <div class="main-container">
    <?php
    ini_set('memory_limit', '512M');
    set_time_limit(180);
    include_once("navBar.php");
    include_once("generalSearchBar.php");
    include_once("constants.php");

    // Always set the default state to false (ungrouped) unless toggled by user action
    // $isGrouped = false;  // Default to ungrouped

    // Handle toggle change via POST request
    // if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggleGrouping'])) {
    //   $isGrouped = $_POST['toggleGrouping'] === 'true';
    //   $_SESSION['isGrouped'] = $isGrouped; // Update session if needed for consistency in this session
    // }

    if (isset($_GET["search"])) {
        $phylumsToSearch = array();
        $selectedFilter = $_GET["filterphylum"] ?? ["All"];
        $searchedAll = in_array("All", $selectedFilter);
        if ($searchedAll) {
          $phylumsToSearch = array_keys($allPhylumsAvailableAndURLs);
        } else {
            foreach ($selectedFilter as $r) {
                if (array_key_exists($r, $allPhylumsAvailableAndURLs)) {
                    array_push($phylumsToSearch, $r);
                }
            }
        }
        $searchTerm = $_GET['search'] ?? '';
        $stageSearch = $_GET['stageSearch'] ?? '';
        $agefilterstart = $_GET['agefilterstart'] ?? '';
        $agefilterend = $_GET['agefilterend'] ?? '';
        $formalResponse = [];
        $synonymResponse = [];
        $usedSynonymFallback = false;
        $ctx = stream_context_create([
            'http' => ['timeout' => 8, 'ignore_errors' => true],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
        ]);
        foreach ($phylumsToSearch as $phylum) {
          $baseUrl = rtrim($allPhylumsAvailableAndURLs[$phylum], '/');
          $url = $baseUrl . "/searchAPI.php"
          ."?searchquery=".urlencode($searchTerm)
          ."&stagefilter=".urlencode($stageSearch)
          ."&agefilterstart=".urlencode($agefilterstart)
          ."&agefilterend=".urlencode($agefilterend);
          $raw = @file_get_contents($url, false, $ctx);
          if (!$raw) {
            continue;
          }
          $decodedResponse = json_decode($raw, true);
          unset($raw);
          if (!$decodedResponse) {
            continue;
          }

          // Support both response shapes:
          // 1) { data: {...}, isSynonym: bool }
          // 2) { genusName: {...}, ... }
          $phylumData = $decodedResponse;
          $isSynonymResult = false;
          if (isset($decodedResponse["data"]) && is_array($decodedResponse["data"])) {
            $phylumData = $decodedResponse["data"];
            $isSynonymResult = !empty($decodedResponse["isSynonym"]);
          }

          if (empty($phylumData)) {
            continue;
          }

          // Strip heavy metadata to preserve memory across all 25 subsites
          $compactData = [];
          foreach ($phylumData as $genus => $genusInfo) {
            $compactData[$genus] = [
              'beginning_stage' => $genusInfo['beginning_stage'] ?? 'Unknown'
            ];
          }
          unset($decodedResponse, $phylumData);

          if ($isSynonymResult) {
            $synonymResponse[$phylum] = $compactData;
          } else {
            $formalResponse[$phylum] = $compactData;
          }
        }

        // Lexicon-style global fallback:
        // only use synonym hits when no formal genus hits were found at all.
        if (!empty($formalResponse)) {
            $response = $formalResponse;
        } else if (!empty($synonymResponse)) {
            $response = $synonymResponse;
            $usedSynonymFallback = true;
        } else {
            $response = [];
        }

        if ($response) {
            // Sorting logic based on button clicked
            // if (isset($_POST['sortAlphabetically'])) {
            //     usort($response, function ($a, $b) {
            //         return strcmp($a['Genus'], $b['Genus']);
            //     });
            // } else {
            //     usort($response, function ($a, $b) {
            //         return $a['beginning_date'] - $b['beginning_date'];
            //     });
            // }

            $colors = [];
            foreach($stages as $stage) {
                $colors[$stage["stage"]] = $stage["color"];
            }
            if ($usedSynonymFallback) { ?>
              <h4 style='text-align: center;'>No genera with name "<?= htmlspecialchars($searchTerm) ?>" were found in formal genus listings. Showing matches found in Synonyms instead.</h4>
              <br><br>
            <?php }
            // Grouping logic if toggle is on
            /*
            if ($isGrouped) {
                // Group fossils by Class and then by Order
                $groupedFossils = [];
                foreach ($response as $item) {
                    $class = $item['Class'] ?? 'Unknown Class';
                    $order = $item['Order'] ?? 'Unknown Order';

                    if (!isset($groupedFossils[$class])) {
                        $groupedFossils[$class] = [];
                    }
                    if (!isset($groupedFossils[$class][$order])) {
                        $groupedFossils[$class][$order] = [];
                    }
                    $groupedFossils[$class][$order][] = $item;
                }?>
            <div class="accordion" id="classAccordion">
                <!-- The below code is not fully fixed -->
                <?php foreach ($response as $phylum => $generas): ?>
                    <?php foreach ($generas as $genera => $generaInfo): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-<?= htmlspecialchars($class) ?>">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= htmlspecialchars($class) ?>" aria-expanded="true" aria-controls="collapse-<?= htmlspecialchars($class) ?>">
                                <?= htmlspecialchars($class) ?>
                                </button>
                            </h2>
                            <div id="collapse-<?= htmlspecialchars($class) ?>" class="accordion-collapse collapse show" aria-labelledby="heading-<?= htmlspecialchars($class) ?>">
                                <div class="accordion-body">
                                    <div class="accordion" id="orderAccordion-<?= htmlspecialchars($class) ?>">
                                        <?php foreach ($orders as $order => $fossils): ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading-<?= htmlspecialchars($order) ?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= htmlspecialchars($order) ?>" aria-expanded="false" aria-controls="collapse-<?= htmlspecialchars($order) ?>">
                                                <?= htmlspecialchars($order) ?>
                                            </button>
                                            </h2>
                                            <div id="collapse-<?= htmlspecialchars($order) ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?= htmlspecialchars($order) ?>">
                                                <div class="accordion-body">
                                                    <div class="cards w-100">
                                                    <?php foreach ($fossils as $item):
                                                        $backgroundColor = implode(",", explode("/", $colors[$item['beginning_stage']]));
                                                        $generaName = htmlspecialchars($item['Genus']); ?>
                                                        <div class="card">
                                                            <div style="background-color: rgba(<?= $backgroundColor ?>, 1.0);" class="card-body">
                                                                <a href="displayInfo.php?genera=<?= urlencode($generaName); ?>" style="color: black;"><?= $generaName ?></a>
                                                            </div> 
                                                        </div> 
                                                    <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
              <?php endforeach; ?>
            </div>

          <?php } else { ?> */ ?>
            <!-- default ungrouped default display -->
            <div class="accordion" id="phylumAccordion">
                <?php 
                $isFirst = true; // Track the first phylum
                foreach ($response as $phylum => $generas): ?>
                    <div class="accordion-item">
                        <!-- Accordion Header for the Phylum -->
                        <h2 class="accordion-header" id="heading-<?= htmlspecialchars($phylum) ?>">
                            <button class="accordion-button <?= $isFirst ? '' : 'collapsed' ?>" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-<?= htmlspecialchars($phylum) ?>" 
                                    aria-expanded="<?= $isFirst ? 'true' : 'false' ?>" 
                                    aria-controls="collapse-<?= htmlspecialchars($phylum) ?>">
                                <?= htmlspecialchars($phylum) ?>
                            </button>
                        </h2>
                        <!-- Collapsible Content for the Phylum -->
                        <div id="collapse-<?= htmlspecialchars($phylum) ?>" 
                            class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>" 
                            aria-labelledby="heading-<?= htmlspecialchars($phylum) ?>" 
                            data-bs-parent="#phylumAccordion">
                            <div class="accordion-body">
                                <div class="cards w-100">
                                    <?php foreach ($generas as $genera => $generaInfo): ?>
                                        <?php
                                        $backgroundColor = implode(",", explode("/", $colors[$generaInfo['beginning_stage']] ?? '255/255/255'));
                                        $generaName = htmlspecialchars($genera);
                                        ?>
                                        <div class="card">
                                            <div style="background-color: rgba(<?= $backgroundColor ?>, 1.0);" class="card-body">
                                                <a href="<?= $allPhylumsAvailableAndURLs[$phylum] ?>/displayInfo.php?genera=<?= urlencode($generaName); ?>" style="color: black;"><?= $generaName ?></a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $isFirst = false; // Set the flag to false after the first phylum ?>
                <?php endforeach; ?>
            </div>
          <?php /* } */ 
        } else { ?>
            <br><br>
            <h4 style='text-align: center;'>No genera found.</h4> 
            <?php }
    } ?>
    </div>
    <!-- <script>
      document.getElementById('expand-all').addEventListener('click', function() {
        let accordions = document.querySelectorAll('.accordion-collapse');
        accordions.forEach(accordion => {
          if (!accordion.classList.contains('show')) {
            new bootstrap.Collapse(accordion, {
              show: true
            });
          }
        });
      });

      document.getElementById('collapse-all').addEventListener('click', function() {
        let accordions = document.querySelectorAll('.accordion-collapse.show');
        accordions.forEach(accordion => {
          new bootstrap.Collapse(accordion, {
            hide: true
          });
        });
      });
    </script> -->

    <div class="map-container">
      <img src="tree_temp3.png" alt=""  usemap="#Map" id="treeImage"/>
      <div id="hoverBox" class="highlight"></div>
    </div>

    <map name="Map">
      <map name="image-map">      
        <area shape="rect" coords="611,55,738,86"
              data-coords="611,55,738,86"
              href="https://charophyte.treatise.geolex.org/"
              alt="charophyta" title="charophyta">

        <area shape="rect" coords="611,160,751,190"
              data-coords="611,160,751,190"
              href="https://forams.treatise.geolex.org/"
              alt="foraminfera" title="foraminfera">

        <area shape="rect" coords="612,210,729,240"
              data-coords="612,210,729,240"
              href="https://radiolaria.treatise.geolex.org/"
              alt="radiolaria" title="radiolaria">

        <area shape="rect" coords="314,314,669,344"
              data-coords="314,314,669,344"
              href="https://porifera.treatise.geolex.org/"
              alt="porifera" title="porifera">

        <area shape="rect" coords="315,368,641,394"
              data-coords="315,368,641,394"
              href="https://cnidaria.treatise.geolex.org/"
              alt="coelenterata" title="coelenterata">

        <area shape="rect" coords="314,416,414,446"
              data-coords="314,416,414,446"
              href="https://bryozoa.treatise.geolex.org/"
              alt="bryozoa" title="bryozoa">

        <area shape="rect" coords="316,470,445,499"
              data-coords="316,470,445,499"
              href="https://brachiopod.treatise.geolex.org/"
              alt="brachiopods" title="brachiopods">

        <area shape="rect" coords="13,573,136,603"
              data-coords="13,573,136,603"
              href="https://treatise.geolex.org/"
              alt="invertebrates" title="invertebrates">

        <area shape="rect" coords="317,598,430,623"
              data-coords="317,598,430,623"
              href="https://molluscs.treatise.geolex.org/"
              alt="mollusca" title="mollusca">

        <area shape="rect" coords="619,540,930,570"
              data-coords="619,540,930,570"
              href="https://molluscs.treatise.geolex.org/"
              alt="other mollusca" title="other mollusca">

        <area shape="rect" coords="618,591,938,620"
              data-coords="618,591,938,620"
              href="https://ammonoid.treatise.geolex.org/"
              alt="cephalopoda" title="cephalopoda">

        <area shape="rect" coords="616,639,718,672"
              data-coords="616,639,718,672"
              href="https://bivalves.treatise.geolex.org/"
              alt="bivalves" title="bivalves">

        <area shape="rect" coords="320,815,448,848"
              data-coords="320,815,448,848"
              href="https://arthropods.treatise.geolex.org/"
              alt="arthopoda" title="arthopoda">

        <area shape="rect" coords="612,739,731,772"
              data-coords="612,739,731,772"
              href="https://trilobite.treatise.geolex.org/"
              alt="trilobites" title="trilobites">

        <area shape="rect" coords="613,791,926,819"
              data-coords="613,791,926,819"
              href="https://arthropods.treatise.geolex.org/"
              alt="chelicerata" title="chelicerata">

        <area shape="rect" coords="614,844,841,874"
              data-coords="614,844,841,874"
              href="https://crustaceans.treatise.geolex.org/"
              alt="crustaceans" title="crustaceans">
        
        <!--
        <area shape="rect" coords="612,899,700,930"
              data-coords="612,899,700,930"
              href="https://arthropods.treatise.geolex.org/"
              alt="insects" title="insects"> -->

        <area shape="rect" coords="317,982,475,1011"
              data-coords="317,982,475,1011"
              href="https://echinoderm.treatise.geolex.org/"
              alt="echinodermata" title="echinodermata">

        <area shape="rect" coords="316,1080,446,1110"
              data-coords="316,1080,446,1110"
              href="https://graptolite.treatise.geolex.org/"
              alt="graptolites" title="graptolites">

        <area shape="rect" coords="614,956,723,984"
              data-coords="614,956,723,984"
              href="https://echinoderm.treatise.geolex.org/"
              alt="crinoids" title="crinoids">

        <area shape="rect" coords="613,1009,842,1038"
              data-coords="613,1009,842,1038"
              href="https://echinoderm.treatise.geolex.org/"
              alt="sea stars" title="sea stars">

        <area shape="rect" coords="612,1117,746,1145"
              data-coords="612,1117,746,1145"
              href="https://tracefossils.treatise.geolex.org/"
              alt="trace fossils" title="trace fossils">

        <area shape="rect" coords="613,1173,724,1203"
              data-coords="613,1173,724,1203"
              href="https://conodonts.treatise.geolex.org/"
              alt="conodonts" title="conodonts">

        <area shape="rect" coords="614,1230,695,1259"
              data-coords="614,1230,695,1259"
              href="https://worms.treatise.geolex.org/"
              alt="worms" title="worms">

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const hoverBox = document.getElementById("hoverBox");
        const areas = document.querySelectorAll("area");

        areas.forEach(area => {
          area.addEventListener("mouseenter", function () {
            const coords = this.getAttribute("data-coords").split(",");
            hoverBox.style.left = `${coords[0]}px`;
            hoverBox.style.top = `${coords[1]}px`;
            hoverBox.style.width = `${coords[2] - coords[0]}px`;
            hoverBox.style.height = `${coords[3] - coords[1]}px`;
            hoverBox.style.display = "block";
          });

          area.addEventListener("mouseleave", function () {
            hoverBox.style.display = "none";
          });
        });
      });
    </script>
</body>
</html>