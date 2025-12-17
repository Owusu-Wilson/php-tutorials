<?php

require 'functions.php';
require 'Database.php';
require 'router.php';



// Connect to the database and execute a query


$config = require  'config.php';

$db = new Database($config['database'], 'root', 'my-secret-pw');
$posts = $db->query('SELECT * FROM posts');


foreach ($posts as $post) {
    echo "<h1>" . $post['title'] . "</h1>" . "<br>";
    echo $post['body'] . "<br><br>";
}
// router($current_uri);