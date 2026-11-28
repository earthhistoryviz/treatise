<?php
require_once __DIR__ . '/multiSiteHelper.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = getSiteDbName();
$output = '';
$columnNames = array();
$excelColumnNames = array();
$excelColumnNamesWithIndexes = array();

global $conn;
$conn = @new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // In multi-site mode, if specific site DB is not yet created, don't crash fatal if on portal
    if (!isMultiSiteMode() || getSiteName() !== 'treatise') {
        die("Connection failed to database " . htmlspecialchars($dbname) . ": " . $conn->connect_error);
    }
} else {
    $conn->set_charset("utf8mb4");

    $query = "SHOW COLUMNS FROM fossil";
    $result = $conn->query($query);

    if ($result) {
        $amountOfColumns = 0;
        $allColumnNames = [];
        while ($row = $result->fetch_assoc()) {
            if ($row['Field'] == 'amount_of_extra_columns' || $row['Field'] == 'ID') {
                $amountOfColumns = (int)$row['Default'];
                continue;
            }
            $allColumnNames[] = $row['Field'];
        }

        if ($amountOfColumns > 0) {
            $excelColumnNames = array_slice($allColumnNames, 0, -(int)$amountOfColumns);
        } else {
            $excelColumnNames = $allColumnNames;
        }

        foreach ($excelColumnNames as $index => $columnName) {
            $excelColumnNamesWithIndexes[$columnName] = $index;
        }
    }
}
