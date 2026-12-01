<?php 
namespace Library\Models;

use Library\Database\Database;
use PDO;
/**
 * Gère les requêtes SQL liées aux livres.
 */
class BookModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
    * On récupère un livre à partir de son id
    */
    public function getBook(int $book_id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `books` INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id` WHERE `books`.`id` = ?');
        $stmt->execute([$book_id]);

        return $stmt->fetch();
    }

    /**
    * Récupère tous les livres avec le nom de leur auteur, triés par titre
    */
    public function getAllBooks(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `books` INNER JOIN `authors` ON `books`.`author_id` = `authors`.`id` ORDER BY `books`.`title`');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Supprime un livre à partir de son id
     */
    public function deleteBook(int $book_id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM `books` WHERE `id` = ?');

        return $stmt->execute([$book_id]);
    }
}
