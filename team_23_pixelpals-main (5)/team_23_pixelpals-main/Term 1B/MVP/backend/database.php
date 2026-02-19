<?php


$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = ""; 
$DB_NAME = "pixelpals_database_group23";

try{
    $db = new PDO("mysql:DB_NAME=$DB_NAME",$DB_USER, $DB_PASS);
    echo("successfully connectedto the database");
} catch(PDOException $ex){
    echo("failed to connect to the database.<br>");
    echo($ex->getMessage());
    exit;
}
?>
