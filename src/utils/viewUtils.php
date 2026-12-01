<?php 
namespace Library\utils;

class ViewUtils 
{
    public static function renderViews(string $template, array $data=[]) 
    {
        extract($data);
        ob_start();
        require_once DOCUMENT_ROOT . '/src/templates/' . $template . '.php';
        $main = ob_get_clean();
        require_once DOCUMENT_ROOT . '/src/templates/default.php';
    }
}