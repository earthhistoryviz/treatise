<?php

include_once("SqlConnection.php");
include_once("TimescaleLib.php");
require_once __DIR__ . '/multiSiteHelper.php';
$timescale = parseTimescale(getSiteAssetPath("uploads/default_timescale.xlsx"));
$rawSearch = $_GET['searchquery'];
$classfilter = $_GET['classfilter'];
$orderfilter = $_GET['orderfilter'];
$subphylumfilter = $_GET['subphylumfilter'];
$subclassfilter = $_GET['subclassfilter'];
$geographyfilter = $_GET['geographyfilter'];
$stagefilter = $_GET['stagefilter'];
$agefilterstart = $_GET['agefilterstart'];
$agefilterend = $_GET['agefilterend'];
$periodfilter = $_GET['periodfilter'];
$genusOnly = $_GET['genusOnly'];
$addSynonyms = $_GET['addSynonyms'];

// Map stages to ages
$stageMap = [];
foreach ($timescale as $s) {
    $stageMap[strtolower(trim($s['stage']))] = [
        'base' => (float)$s['base'],
        'top'  => (float)$s['top']
    ];
}

// If end date is not given or is invalid (end older than start; number larger means earlier/farther down from now)
if (!isset($_GET['agefilterend']) || $agefilterend == "" || $agefilterstart < $agefilterend) {
    $agefilterend = $agefilterstart;
}
if (!$geographyfilter || $geographyfilter == "All") {
    $geographyfilter = "";
}
if (!$stagefilter || $stagefilter == "All") {
    $stagefilter = "";
} elseif ($agefilterstart == "") {
    // stagefilter applied; agefilterstart not given
    // convert stagefilter into age range
    $key = strtolower(trim($stagefilter));
    if (isset($stageMap[$key])) {
        $agefilterstart = $stageMap[$key]['base'];
        $agefilterend   = $stageMap[$key]['top'];
    }
     else {
        // age filter is set to an invalid number until the input stage is found in stageMap
        // this ensures nothing is returned when provided with an incorrect/empty stage
        $agefilterstart = -1;
        $agefilterend   = -1;
    }
    // stagefilter converted into agefilter; stagefilter is no longer used
    $stagefilter = "";
}
if (!$classfilter || $classfilter == "All") {
    $classfilter = "";
}
if (!$orderfilter || $orderfilter == "All") {
    $orderfilter = "";
}
if (!$subphylumfilter || $subphylumfilter == "All") {
    $subphylumfilter = "";
}
if (!$subclassfilter || $subclassfilter == "All") {
    $subclassfilter = "";
}

$searchquery = '%' . $rawSearch . '%';
$geographyfilter = '%' . $geographyfilter . '%';
$stagefilter = '%' . $stagefilter . '%';
$classfilter = '%' . $classfilter . '%';
$orderfilter = '%' . $orderfilter . '%';
$subphylumfilter = '%' . $subphylumfilter . '%';
$subclassfilter = '%' . $subclassfilter . '%';

// POTENTIAL OPTIMIZATION: Instead of selecting all columns, we could select only the columns we need and echo early
// allColumnNames comes from SqlConnection.php, it is an array of all the column names in the fossil table
// including columns manually defined in create_db.php and the excel file
// we use it in searchAPI.php to define all columns that will be returned in the JSON response
if ($genusOnly == "true") {
    $allColumnNames = ["Genus"];
}

if ($addSynonyms == "true") {
    $allColumnNames = array_merge($allColumnNames, ["Synonyms"]);
}

$sql = "SELECT * FROM fossil WHERE Genus LIKE ? AND (geography LIKE ? OR geography IS NULL) AND beginning_stage LIKE ?";
if ($subphylumfilter == "%%") {
    $sql .= " AND (Subphylum LIKE ? OR Subphylum IS NULL)";
} else {
    $sql .= " AND Subphylum LIKE ?";
}
if ($classfilter == "%%") {
    $sql .= " AND (Class LIKE ? OR Class IS NULL)";
} else {
    $sql .= " AND Class LIKE ?";
}
if ($subclassfilter == "%%") {
    $sql .= " AND (Subclass LIKE ? OR Subclass IS NULL)";
} else {
    $sql .= " AND Subclass LIKE ?";
}
if ($orderfilter == "%%") {
    $sql .= " AND (`Order` LIKE ? OR `Order` IS NULL)";
} else {
    $sql .= " AND `Order` LIKE ?";
}
$params = ["sssssss", &$searchquery, &$geographyfilter, &$stagefilter, &$subphylumfilter, &$classfilter, &$subclassfilter, &$orderfilter];

if ($agefilterstart != "") {
    $sql .= " AND NOT (beginning_date < ? OR ending_date > ?) "
         . "AND beginning_date != '' "
         . "AND ending_date != '' ";
    $params[0] .= "dd";
    $agefilterstart_float = (float)$agefilterstart;
    $agefilterend_float = (float)$agefilterend;
    $params[] = &$agefilterend_float;
    $params[] = &$agefilterstart_float;
}

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

call_user_func_array([$stmt, 'bind_param'], $params);

if (!$stmt->execute()) {
    die("Error executing query: " . $stmt->error);
}

$result = $stmt->get_result();

$isSynonym = false;
if (!empty($rawSearch) && ($result == false || mysqli_num_rows($result) == 0)) {
    $sql = preg_replace('/SELECT \* FROM fossil WHERE Genus LIKE/', 'SELECT * FROM fossil WHERE Synonyms LIKE', $sql);

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }
    call_user_func_array([$stmt, 'bind_param'], $params);
    if (!$stmt->execute()) {
        die("Error executing query: " . $stmt->error);
    }
    $result = $stmt->get_result();
    $isSynonym = true;
}

$arr = [];
while ($row = $result->fetch_assoc()) {
    $rowData = [];
    foreach ($allColumnNames as $columnName) {
        $rowData[$columnName] = $row[$columnName];
    }
    $genus = $row["Genus"];
    if (empty($genus)) {
        continue;
    }
    $arr[$genus] = $rowData;
}
$conn->close();
header("Content-Type: application/json");
echo json_encode([
    "data" => $arr,
    "isSynonym" => $isSynonym
]);
