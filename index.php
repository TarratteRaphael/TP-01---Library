<?php
require_once __DIR__ . '/config/config.php';
require_once DOCUMENT_ROOT . '/src/utils/viewUtils.php';
require_once DOCUMENT_ROOT . '/vendor/autoload.php';

use Library\Controllers\BookController;
use Library\Controllers\AuthorController;
use Library\Database\Database;

// Pour le passage en POO


// require_once __DIR__ . '/config/config.php';

// require_once DOCUMENT_ROOT . '/database/Database.php';

// require_once DOCUMENT_ROOT . '/models/AuthorModel.php';
// require_once DOCUMENT_ROOT . '/models/BookModel.php';

// require_once DOCUMENT_ROOT . '/utils/viewUtils.php';

// require_once DOCUMENT_ROOT . '/controllers/AuthorController.php';
// require_once DOCUMENT_ROOT . '/controllers/BookController.php';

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