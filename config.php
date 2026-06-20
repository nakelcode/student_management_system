<?php

$host = "localhost";
$username = "root";
$password = "";
$dbname = "student_management_system";

try{
    $db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connection successful!";

} catch(PDOException $e){
    die("Connection Failed: " . $e->getMessage());
}

?>