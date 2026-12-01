<?php

namespace Library\Models;

use PDO;

use Library\Database\Database;
class AuthorModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
    * On récupère l'auteur à partir de son id
    */
    public function getAuthor(int $author_id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `authors` WHERE `id` = ?');
        $stmt->execute([$author_id]);

        return $stmt->fetch();
    }

    /**
    * On récupère les livres de l'auteur à partir de son id
    */
    public function getAuthorsBooks(int $author_id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `books` WHERE `books`.`author_id` = ?');
        $stmt->execute([$author_id]);

        return $stmt->fetchAll();
    }
}