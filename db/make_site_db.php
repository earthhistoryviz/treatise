<?php
// php make_site_db.php <from-site> <new-site>   e.g.  vertebrate amphibia
// Creates treatise_<new-site> with the same tables as treatise_<from-site>.
// Copies logins + lookup tables; leaves genus data (fossil, taxonomy_pdf_links) empty.
// Refuses to run if treatise_<new-site> already exists.
if ($argc !== 3) exit("Usage: php make_site_db.php <from-site> <new-site>\n");
$clean = fn($s) => preg_replace('/[^a-z0-9_]/', '', strtolower($s));
$from = 'treatise_' . $clean($argv[1]);
$to   = 'treatise_' . $clean($argv[2]);
$structureOnly = ['fossil', 'taxonomy_pdf_links'];
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) exit("Could not connect to MySQL: {$conn->connect_error}\n");
$exists = fn($db) => $conn->query("SHOW DATABASES LIKE '" . $conn->real_escape_string($db) . "'")->num_rows > 0;
if (!$exists($from)) exit("Source database $from does not exist.\n");
if ($exists($to)) exit("$to already exists - nothing changed.\n");
$conn->query("CREATE DATABASE `$to` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci") or exit("Create failed: {$conn->error}\n");
echo "Created $to\n";
$tables = $conn->query("SHOW FULL TABLES FROM `$from` WHERE Table_type = 'BASE TABLE'");
while ([$table] = $tables->fetch_row()) {
    $conn->query("CREATE TABLE `$to`.`$table` LIKE `$from`.`$table`") or exit("  $table: {$conn->error}\n");
    if (in_array($table, $structureOnly, true)) { echo "  $table: structure only (empty)\n"; continue; }
    $conn->query("INSERT INTO `$to`.`$table` SELECT * FROM `$from`.`$table`") or exit("  $table copy: {$conn->error}\n");
    echo "  $table: copied {$conn->affected_rows} rows\n";
}
echo "Done. Log in on the new site with the same admin account as {$argv[1]}.\n";
