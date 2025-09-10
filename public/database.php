<?php

// Ce fichier va permettre de définir les informations permettant à PDO de créer une connexion à la BDD

const HOST = "localhost:3310";
const DB_NAME = "db-films";
const USER = "root";
const PASSWORD = "root";

// Fonction permettant de créer et retourner une connexion à la BDD

function creerConnexion(): PDO
{
    try {
        $connexion = new PDO('mysql:host=' . HOST . ';dbname=' . DB_NAME, USER, PASSWORD);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $connexion; // $connexion est une variable de type 'PDO'
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}
