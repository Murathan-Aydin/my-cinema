<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../../config.php';

$user = isset($_GET['user']) ? (int)$_GET['user'] : 0;

function fetchModalData($bdd, $user)
{
    $requete = "
        SELECT user.id AS 'iduser', membership.id AS 'idmembership',
        movie.title AS 'movieTitle', membership.id_subscription AS 'idSub',
        user.lastname, user.firstname, user.email, user.birthdate,
        room.number AS 'salle', room.floor AS 'etage', movie.duration AS 'duration'
        FROM user
        INNER JOIN membership ON membership.id_user = user.id
        INNER JOIN membership_log ON membership.id = membership_log.id_membership
        INNER JOIN movie_schedule ON membership_log.id_session = movie_schedule.id
        INNER JOIN subscription ON subscription.id = membership.id_subscription
        INNER JOIN room ON room.id = movie_schedule.id_room
        INNER JOIN movie ON movie_schedule.id_movie = movie.id
        WHERE user.id = :user
        LIMIT 10;
    ";
    
    $req = $bdd->prepare($requete);
    $req->bindParam(':user', $user, PDO::PARAM_INT);
    $req->execute();
    $modalData = $req->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($modalData);
}

try {
    fetchModalData($bdd, $user);
} catch (PDOException $e) {
    echo "Error : " . $e->getMessage() . PHP_EOL;
}

