<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../../config.php';

$nameSearch = $_POST['nameSearch'] ?? '';
$select = $_POST['select'] ?? '';

function req($bdd, $nameSearch, $select)
{

    $column = match ($select) {
        "lastname" => "user.lastname",
        "firstname" => "user.firstname"
    };
    
    $requete = "
        SELECT user.id AS 'iduser', membership.id AS 'idmembership', user.*,
        membership.*
        FROM user INNER JOIN membership ON membership.id_user = user.id
        WHERE
        $column LIKE :nameSearch
    ";

    $req = $bdd->prepare($requete);
    $req->bindValue(':nameSearch', $nameSearch . '%', PDO::PARAM_STR_CHAR);
    $req->execute();

    $employee = $req->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        "meta" => [
            "page" => "1",
            "next" => "2",
            "prev" => "1",
        ],
        "data" => $employee
    ];

    echo json_encode($response);
}

try {
    req($bdd, $nameSearch, $select);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

