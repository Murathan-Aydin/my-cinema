<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$next = $page + 1;
$prev = $page - 1;
$offset = ($page - 1) * $limit;

$requete = "
    SELECT movie.title AS titleMovie, 
       distributor.name AS nameDistributor, 
       genre.name AS genreName, 
       movie.director AS directorName, 
       movie.duration AS Movieduration, 
       DATE_FORMAT(movie.release_date, '%D %b %Y') AS movieRealseDate, 
       movie.rating AS ageRating 
    FROM movie 
    INNER JOIN distributor ON movie.id_distributor = distributor.id 
    INNER JOIN movie_genre ON movie.id = movie_genre.id_movie 
    INNER JOIN genre ON movie_genre.id_genre = genre.id 
    LIMIT :limit OFFSET :offset
";

try {
    $totalReq = $bdd->query("SELECT COUNT(*) as totalMovies FROM movie");
    $totalMovies = $totalReq->fetch(PDO::FETCH_ASSOC)['totalMovies'];
    $totalPages = ceil($totalMovies / $limit);

    $req = $bdd->prepare($requete);
    $req->bindValue(':limit', $limit, PDO::PARAM_INT);
    $req->bindValue(':offset', $offset, PDO::PARAM_INT);
    $req->execute();
    $movies = $req->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        'meta' => [
            'totalMovies' => $totalMovies,
            'prev' => $prev,
            'currentPage' => $page,
            'next' => $next,
            'totalPages' => $totalPages,
            'limit' => $limit,
        ],
        'data' => $movies
    ];

    header('Content-Type: application/json');
    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
