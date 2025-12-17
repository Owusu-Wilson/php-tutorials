<?php

$current_uri = parse_url($_SERVER['REQUEST_URI'])['path'];




function abort($code = 404){
     http_response_code( $code);
            require("controllers/{$code}.php") ;
            die();
}
function router($uri){
   
    match ($uri) {
        '/' => require('controllers/index.php'),
        '/about' => require('controllers/about.php'),
        '/blog' => require('controllers/blog.php'),
        '/contact' => require('controllers/contact.php'),
        '/login' => require('controllers/login.php'),
        '/pricing' => require('controllers/pricing.php'),
        default => abort()

        
    };
}

