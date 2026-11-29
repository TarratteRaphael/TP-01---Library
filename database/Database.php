<?php

//  function db() {
//     try {

//     $options = [
//         PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
//         PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
//     ];

//     $db = new PDO('sqlite:' . DOCUMENT_ROOT . '/assets/sql/database.sqlite', null, null, 
//     $options
// );
//     return $db;
//     }
//     catch (PDOException $error) {
//         var_dump($error);
//         die;
//     }
// }

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {

    }

    public static function getInstance(): PDO
    {
                if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'sqlite:' . DOCUMENT_ROOT . '/assets/sql/database.sqlite',
                    null,
                    null,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $error) {
                var_dump($error);
                die;
            }
        }

        return self::$instance;
    }
}
