<?php
require_once "database.php";
$connexion = creerConnexion();

// Fonction permettant de lister tous les films

function getAllFilms(PDO $connexion): array
{
    $requete = "SELECT films.id, films.titre, films.realisateur, films.annee, films.duree, films.synopsis
            FROM films";
    $requetePDO = $connexion->prepare($requete);
    $requetePDO->execute();
    $listeFilms = $requetePDO->fetchAll(PDO::FETCH_ASSOC);
    return $listeFilms;
}
// Fonction permettant de récupérer le genre d'un film
function getFilmGenre(PDO $connexion, int $id): array
{
    $requete = "SELECT genres.nom
            FROM films, genres
            WHERE films.genre_id = genres.id
            AND films.id = :id";
    $requetePDO = $connexion->prepare($requete);
    $requetePDO->bindValue(':id', $id, PDO::PARAM_INT);
    $requetePDO->execute();
    $genreFilm = $requetePDO->fetch(PDO::FETCH_ASSOC);
    return $genreFilm;
}

// Fonction permettant de récupérer les détails d'un film
function getFilmDetails(PDO $connexion, int $id): array
{
    $requete = "SELECT films.id, films.titre, films.realisateur, films.annee, films.duree, films.synopsis, genres.nom AS genre, films.note
            FROM films
            JOIN genres ON films.genre_id = genres.id
            WHERE films.id = :id";
    $requetePDO = $connexion->prepare($requete);
    $requetePDO->bindValue(':id', $id, PDO::PARAM_INT);
    $requetePDO->execute();
    $detailsFilm = $requetePDO->fetch(PDO::FETCH_ASSOC);
    return $detailsFilm;
}
