<?php
// /**
//  * Affiche la page d'un auteur et de ses livres (404 si l'auteur n'existe pas)
//  */
// function showAuthorCtrl() {

//     $author_id = null;
    
//     if (!empty($_GET['id']) && ctype_digit($_GET['id'])) {
//         // on nettoie le paramètre pour se protéger contre les injections de code.
//         $author_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
//     }
    
//     if (!$author_id) {
//         die("Vous devez définir un paramètre id valide dans l'url");
//     }

//     $author = getAuthor($author_id);
    
//     if (!$author) {
//         http_response_code(404);
//         die('Auteur introuvable.');
//     }
    
//     $books = getAuthorsBooks($author_id);

//     $title = $author['name'];
    
//     $heading = $author['name'];

//     renderViews('authors/showAuthors', compact('title', 'heading', 'author', 'books'));
// }


/**
 * Gère la page d'un auteur et de ses livres.
 */
class AuthorController
{
    private AuthorModel $authorModel;

    public function __construct()
    {
        $this->authorModel = new AuthorModel();
    }

    /**
     * Affiche la page d'un auteur et de ses livres (404 si l'auteur n'existe pas)
     */
    public function show(): void
    {
        $author_id = null;

        if (!empty($_GET['id']) && ctype_digit($_GET['id'])) {
            $author_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        }

        if (!$author_id) {
            die("Vous devez définir un paramètre id valide dans l'url");
        }

        $author = $this->authorModel->getAuthor($author_id);

        if (!$author) {
            http_response_code(404);
            die('Auteur introuvable.');
        }

        $books = $this->authorModel->getAuthorsBooks($author_id);

        $title = $author['name'];
        $heading = $author['name'];

        renderViews('authors/showAuthors', compact('title', 'heading', 'author', 'books'));
    }
}