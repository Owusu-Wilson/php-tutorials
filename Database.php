<?php

class Database
{
    public $connetion;


    public function __construct($config, $username='root', $password='my-secret-pw')
    {
       
        $dsn = 'mysql:' . http_build_query($config, '', ';');
        $this->connetion = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    
    public function query($query)
    {

        $statement = $this->connetion->prepare($query);
        $statement->execute();
        return $statement->fetchAll(); //fetch as associative array rather than numeric indedexed array


    }

}