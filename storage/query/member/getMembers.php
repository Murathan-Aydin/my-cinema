<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../../config.php';
$page = 1; //isset($_GET['page']) ? (int)$_GET['page'] : 1
$limit = 10;
$next = $page + 1;
$prev = $page - 1;
$offset = ($page - 1) * $limit;

function req($bdd, $page, $limit, $next, $prev)
{    
    $requete = "
        SELECT user.id AS 'iduser', membership.id AS 'idmembership', user.*,
        membership.*
        FROM user INNER JOIN membership ON membership.id_user = user.id
        LIMIT 10
    ";

    $totalReq = $bdd->query("SELECT COUNT(id_user) as totalEmployee FROM employee");
    $totalEmployee = $totalReq->fetch(PDO::FETCH_ASSOC)['totalEmployee'];
    $totalPages = ceil($totalEmployee / $limit);

    $req = $bdd->query($requete);
    $employee = $req->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        'meta' => [
            'totalEmployee' => $totalEmployee,
            'prev' => $prev,
            'currentPage' => $page,
            'next' => $next,
            'totalPages' => $totalPages,
            'limit' => $limit,
        ],
        'data' => $employee
    ];

    echo json_encode($response);
}

try {
    req($bdd, $page, $limit, $next, $prev);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
