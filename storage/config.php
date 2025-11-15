<?php 

error_reporting(E_ALL);
ini_set("display_errors", 1);

$host = '127.0.0.1'; // Au lieu de 'localhost'
$dbname = 'cinema';
$username = 'root';
$password = 'Azer710?';

try 
{
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e)
{
    die('Erreur : '.$e->getMessage());
}
