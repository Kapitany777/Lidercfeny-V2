<?php

include_once("DatabaseConfig.php");

class Database extends PDO
{
    private $host;
    private $user;
    private $password;
    private $database;
    private $charset;

    public function __construct()
    {
        $this->host = DB_HOST;
        $this->user = DB_USER;
        $this->password = DB_PASSWORD;
        $this->database = DB_DATABASE;
        $this->charset = DB_CHARSET;

        $attr = "mysql:host=$this->host;dbname=$this->database;charset=$this->charset";

        $options =
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            );

        try
        {
            parent::__construct($attr, $this->user, $this->password, $options);
        }
        catch (PDOException $e)
        {
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
    }
}
