<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$next = $page + 1;
$prev = $page - 1;
$offset = ($page - 1) * $limit;

$nameSearch = $_POST['nameSearch'] ?? "";
$select = $_POST['select'] ?? "";

$column = match ($select) {
    "genre" => "genre.name",
    "distributeur" => "distributor.name",
    "distributor" => "distributor.name",
    "nom" => "movie.title",
    "name" => "movie.title",
    default => "movie.title"
};

try {
    $totalQuery = $bdd->prepare("
        SELECT COUNT(*) as totalMovies 
        FROM movie 
        INNER JOIN distributor ON movie.id_distributor = distributor.id 
        INNER JOIN movie_genre ON movie.id = movie_genre.id_movie 
        INNER JOIN genre ON movie_genre.id_genre = genre.id 
        WHERE $column LIKE :nameSearch
    ");
    $totalQuery->bindValue(':nameSearch', "$nameSearch%", PDO::PARAM_STR);
    $totalQuery->execute();
    $totalMovies = $totalQuery->fetch(PDO::FETCH_ASSOC)['totalMovies'];
    $totalPages = ceil($totalMovies / $limit);

    $query = $bdd->prepare("
        SELECT 
            movie.title AS titleMovie, 
            distributor.name AS nameDistributor, 
            genre.name AS genreName, movie.director AS directorName, movie.duration AS Movieduration, 
            DATE_FORMAT(movie.release_date, '%D %b %Y') AS movieRealseDate, movie.rating AS ageRating
        FROM movie
        INNER JOIN distributor ON movie.id_distributor = distributor.id
        INNER JOIN movie_genre ON movie.id = movie_genre.id_movie
        INNER JOIN genre ON movie_genre.id_genre = genre.id
        WHERE $column LIKE :nameSearch
        LIMIT :limit OFFSET :offset
    ");

    $query->bindValue(':nameSearch', "$nameSearch%", PDO::PARAM_STR);
    $query->bindValue(':limit', $limit, PDO::PARAM_INT);
    $query->bindValue(':offset', $offset, PDO::PARAM_INT);
    $query->execute();
    $data = $query->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        'meta' => [
            'totalMovies' => $totalMovies,
            'prev' => $prev,
            'currentPage' => $page,
            'next' => $next,
            'totalPages' => $totalPages,
            'limit' => $limit,
        ],
        'data' => $data
    ];
    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
