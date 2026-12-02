<?php
require_once __DIR__ . '/config/config.php';
require_once DOCUMENT_ROOT . '/vendor/autoload.php';

use Library\Controllers\BookController;
use Library\Controllers\AuthorController;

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