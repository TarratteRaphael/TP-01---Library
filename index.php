<?php

    // // fichier config qui définit la constante DOCUMENT_ROOT
    // require_once __DIR__ . '/config/config.php';

    // // Connexion à la base de données
    // require_once DOCUMENT_ROOT . '/database/db_connect.php';
    // $pdo = db();

    // // Fichiers modèles
    // require_once DOCUMENT_ROOT . '/models/authors.php';
    // require_once DOCUMENT_ROOT . '/models/books.php';

    // //fichier de fonction renderViews
    // require_once DOCUMENT_ROOT . '/utils/viewUtils.php';

    // // Fichiers controleurs
    // require_once DOCUMENT_ROOT . '/controllers/authors.php';
    // require_once DOCUMENT_ROOT . '/controllers/books.php';  

    // // Récupère la page demandée dans l'URL (vide si aucun paramètre "page")

    // $page = $_GET["page"] ?? "";

    // //Routeur
    // match ($page) {
    // "", "home" => listBookCtrl(),
    // "book" => showBookCtrl(),
    // "author" => showAuthorCtrl(),
    // "delete" => deleteBookCtrl(),
    // default => listBookCtrl()
    // };


    
// Pour le passage en POO

require_once __DIR__ . '/config/config.php';

require_once DOCUMENT_ROOT . '/database/Database.php';

require_once DOCUMENT_ROOT . '/models/AuthorModel.php';
require_once DOCUMENT_ROOT . '/models/BookModel.php';

require_once DOCUMENT_ROOT . '/utils/viewUtils.php';

require_once DOCUMENT_ROOT . '/controllers/AuthorController.php';
require_once DOCUMENT_ROOT . '/controllers/BookController.php';

$bookController = new BookController();
$authorController = new AuthorController();

$page = $_GET['page'] ?? '';

match ($page) {
    '', 'home' => $bookController->list(),
    'book'     => $bookController->show(),
    'author'   => $authorController->show(),
    'delete'   => $bookController->delete(),
    default    => $bookController->list()
};