<?php 

require ".env.php";
require "models/DBAbstract.php";
require "librarys/Enano.php";
session_start();

$section = "landing";

if(isset($_GET['slug'])){
    $section = $_GET['slug'];
}

if(!file_exists("controllers/".$section."Controller.php")){
    $section = "error404";
}

include "controllers/".$section."Controller.php";

?>