<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Compare Diversity Curves</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.plot.ly/plotly-2.35.2.min.js" charset="utf-8"></script>
  <link rel="stylesheet" type="text/css" href="style.css"/>
</head>
<body>
<div class="main-container">
  <?php
  session_start();
  $auth = $_SESSION["loggedIn"];
  include_once("navBar.php");
  include_once("constants.php"); // provides $allPhylumsAvailableAndURLs

  $selectedPhylums = isset($_GET['phylums']) ? $_GET['phylums'] : [];
  ?>

  <div class="container mt-5">
    <h1 style="text-align: center">Compare Diversity Curves Across Phylums</h1>
    <p class="text-center text-muted">Select one or more phylum to plot their total genera counts on the same chart.</p>

    <form method="GET" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <div class="d-flex flex-column align-items-center gap-3 mt-4">
        <div class="d-flex flex-row align-items-start gap-3">
          <label class="form-label mt-2">Select Phylum:</label>
          <div>
            <select name="phylums[]" multiple size="10" class="form-select" style="width: 260px;">
              <?php foreach ($allPhylumsAvailableAndURLs as $phylum => $url): ?>
                <option value="<?= htmlspecialchars($phylum) ?>"
                  <?= in_array($phylum, $selectedPhylums) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($phylum) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple.</small>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 160px;">Plot</button>
      </div>
    </form>
  </div>

  <?php if (!empty($selectedPhylums)): ?>
    <?php
    $allPhylumData = [];
    $fossilsSkipped = 0;
    $globalMaxDate = PHP_INT_MIN;
    $globalMinDate = PHP_INT_MAX;

    foreach ($selectedPhylums as $phylum) {
      if (!array_key_exists($phylum, $allPhylumsAvailableAndURLs)) continue;

      $baseUrl = $allPhylumsAvailableAndURLs[$phylum];
      $apiUrl = $baseUrl . "/searchAPI.php?searchquery=";
      $raw = @file_get_contents($apiUrl);
      if (!$raw) continue;

      $decoded = json_decode($raw, true);
      if (!isset($decoded['data'])) continue;

      $entries = [];
      foreach ($decoded['data'] as $genus => $info) {
        $bDate = floatval($info['beginning_date'] ?? 0);
        $eDate = floatval($info['ending_date'] ?? 0);

        if ($bDate >= 750 || $eDate >= 750) {
          $fossilsSkipped++;
          continue;
        }

        $entries[] = ['beginning_date' => $bDate, 'ending_date' => $eDate];
        if ($bDate > $globalMaxDate) $globalMaxDate = $bDate;
        if ($eDate < $globalMinDate) $globalMinDate = $eDate;
      }
      $allPhylumData[$phylum] = $entries;
    }

    if ($globalMaxDate === PHP_INT_MIN) $globalMaxDate = 0;
    if ($globalMinDate === PHP_INT_MAX) $globalMinDate = 0;

    $timeBlockStep = 1;
    $maxBlock = (int)(ceil($globalMaxDate / $timeBlockStep) * $timeBlockStep);
    $timeBlocks = range($maxBlock, 0, -$timeBlockStep);

    $counts = [];
    foreach ($allPhylumData as $phylum => $entries) {
      $counts[$phylum] = [];
      foreach ($timeBlocks as $time) {
        $counts[$phylum][$time] = ['Total' => 0, 'New' => 0, 'Extinct' => 0];
        foreach ($entries as $e) {
          $b   = $e['beginning_date'];
          $end = $e['ending_date'];
          // Total
          if ($b >= $time && ($end <= $time || $end == 0)) {
            $counts[$phylum][$time]['Total']++;
          }
          // New
          if ($b >= $time && $b < $time + $timeBlockStep) {
            $counts[$phylum][$time]['New']++;
          }
          // Extinct
          if ($end > 0 && $end >= $time && $end < $time + $timeBlockStep) {
            $counts[$phylum][$time]['Extinct']++;
          }
        }
      }
    }

    // Build JSON for JS — maxDate per phylum for correct stage filtering
    $jsData = [];
    foreach ($counts as $phylum => $blockCounts) {
      $phylumEntries = $allPhylumData[$phylum];
      $phylumMaxDate = count($phylumEntries) > 0
        ? max(array_column($phylumEntries, 'beginning_date'))
        : 0;

      $xArr = array_keys($blockCounts);
      $totalArr = array_column(array_values($blockCounts), 'Total');
      $newArr = array_column(array_values($blockCounts), 'New');
      $extinctArr = array_column(array_values($blockCounts), 'Extinct');

      $jsData[] = [
        'phylum'  => $phylum,
        'x'       => $xArr,
        'total'   => $totalArr,
        'new'     => $newArr,
        'extinct' => $extinctArr,
        'maxDate' => $phylumMaxDate,
      ];
    }
    ?>

    <?php if ($fossilsSkipped > 0): ?>
      <div class="container mt-3">
        <h4 style="text-align: center">Note: There are <?= $fossilsSkipped ?> fossils older than 750 Ma not shown on the following charts</h4>
      </div>
    <?php endif; ?>

    <div id="plot-total"   class="mb-5 w-75"></div>
    <div id="plot-new"     class="mb-5 w-75"></div>
    <div id="plot-extinct" class="mb-5 w-75"></div>

    <script>
    (function() {
      const rawData = <?= json_encode($jsData) ?>;


        const stage_ranges = {
            'Hadean': [[4600, 4000], [174/255, 2/255, 126/255]],
            'Eoarchean': [[4000, 3600], [218/255, 3/255, 127/255]],
            'Paleoarchean': [[3600, 3200], [244/255, 68/255, 159/255]],
            'Mesoarchean': [[3200, 2800], [247/255, 104/255, 169/255]],
            'Neoarchean': [[2800, 2500], [249/255, 155/255, 193/255]],
            'Siderian': [[2500, 2300], [247/255, 79/255, 124/255]],
            'Rhyacian': [[2300, 2050], [247/255, 91/255, 137/255]],
            'Orosirian': [[2050, 1800], [247/255, 104/255, 152/255]],
            'Statherian': [[1800, 1600], [248/255, 117/255, 167/255]],
            'Calymmian': [[1600, 1400], [253/255, 192/255, 122/255]],
            'Ectasian': [[1400, 1200], [253/255, 204/255, 138/255]],
            'Stenian': [[1200, 1000], [254/255, 217/255, 154/255]],
            'Tonian': [[1000, 720], [254/255, 191/255, 78/255]],
            'Cryogenian': [[720, 635], [254/255, 204/255, 92/255]],
            'Ediacaran': [[635, 538.8], [254/255, 217/255, 106/255]],
            'Cambrian': [[541, 485.37], [153/255, 181/255, 117/255]],
            'Ordovician': [[485.37, 443.83], [51/255, 169/255, 126/255]],
            'Silurian': [[443.83, 419.2], [166/255, 220/255, 181/255]],
            'Devonian': [[419.2, 358.94], [229/255, 183/255, 90/255]],
            'Carboniferous': [[358.94, 298.88], [140/255, 176/255, 108/255]],
            'Permian': [[298.88, 251.9], [227/255, 99/255, 80/255]],
            'Triassic': [[251.9, 201.36], [164/255, 70/255, 159/255]],
            'Jurassic': [[201.36, 145.73], [78/255, 179/255, 211/255]],
            'Cretaceous': [[145.73, 66.04], [140/255, 205/255, 96/255]],
            'Paleogene': [[66.04, 23.04], [253/255, 108/255, 98/255]],
            'Neogene': [[23.04, 2.58], [255/255, 255/255, 51/255]],
            'Quaternary': [[2.58, -20], [255/255, 237/255, 179/255]]
        };

      // Use the true max beginning_date across all selected phylums for stage filtering
      const maxDate = rawData.length ? Math.max(...rawData.map(d => d.maxDate)) : 550;

      const filteredStages = Object.fromEntries(
        Object.entries(stage_ranges).filter(([, [[start, end]]]) => end < maxDate)
      );

      const shapes = Object.keys(filteredStages).map(stage => {
        const [range, color] = filteredStages[stage];
        return {
          type: 'rect', xref: 'x', yref: 'paper',
          x0: range[0], x1: range[1], y0: 0, y1: 0.05,
          fillcolor: `rgba(${color[0]*255}, ${color[1]*255}, ${color[2]*255}, 0.75)`,
          line: { width: 0.25, color: 'black' }
        };
      });

      const annotations = Object.keys(filteredStages).map(stage => {
        const [range] = filteredStages[stage];
        return {
          xref: 'x', yref: 'paper',
          x: (range[0] + range[1]) / 2, y: 0.009,
          text: stage.slice(0, 3),
          showarrow: false,
          font: { size: 15, color: 'black' },
          align: 'center'
        };
      });

      const borderShape = {
        type: 'rect', xref: 'paper', yref: 'paper',
        x0: 0, y0: 0, x1: 1, y1: 1,
        line: { color: 'black', width: 1 },
        fillcolor: 'rgba(0,0,0,0)'
      };

      const allX = rawData.length ? rawData[0].x : [0, 550];
      const paddingTrace = {
        x: [Math.min(...allX), Math.max(...allX)],
        y: [0, 0],
        mode: 'lines',
        line: { color: 'rgba(0,0,0,0)' },
        showlegend: false
      };

      const sharedLayout = (titleText, yLabel) => ({
        title: { text: titleText, font: { weight: 'bold' }, y: 0.91 },
        xaxis: { title: 'Time (Million Years Ago)', autorange: 'reversed', showgrid: false, zeroline: false, ticks: 'outside', ticklen: 8, tickWidth: 2 },
        yaxis: { title: { text: yLabel, standoff: 20 }, showgrid: false, ticks: 'outside', ticklen: 8, tickWidth: 2 },
        height: 800,
        shapes: [...shapes, borderShape],
        annotations: annotations,
        legend: { traceorder: 'normal' }
      });

      const totalTraces = [
        paddingTrace,
        ...rawData.map(d => ({ x: d.x, y: d.total, name: d.phylum, mode: 'lines', stackgroup: 'one' }))
      ];
      const newTraces = [
        paddingTrace,
        ...rawData.map(d => ({ x: d.x, y: d.new, name: d.phylum, mode: 'lines', stackgroup: 'one' }))
      ];
      const extinctTraces = [
        paddingTrace,
        ...rawData.map(d => ({ x: d.x, y: d.extinct, name: d.phylum, mode: 'lines', stackgroup: 'one' }))
      ];

      Plotly.newPlot('plot-total',   totalTraces,   sharedLayout('Total Genera Over Time',   'Number of Genera'));
      Plotly.newPlot('plot-new',     newTraces,     sharedLayout('New Genera Over Time',     'Number of New Genera'));
      Plotly.newPlot('plot-extinct', extinctTraces, sharedLayout('Extinct Genera Over Time', 'Number of Extinct Genera'));

    })();
    </script>

  <?php endif; ?>

</div>
</body>
</html>