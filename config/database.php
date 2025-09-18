<?php
// Basic database connection for Richards Hotel Management System

$host = 'db.fr-pari1.bengt.wasmernet.com';
$username = 'c0f9412a7dd18000ff573de79ff8';
$password = '068cc0f9-412a-7fc6-8000-9f37de81934a';
$database = 'rhms_db';

try {
    $conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

?>