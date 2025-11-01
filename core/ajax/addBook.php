<?php
    include '../model.php';
    
    $loadUser = new Config();


if(isset($_POST['author'])){

    $author = $_POST['author'];
    $title = $_POST['title'];
    $isbn = $_POST['isbn'];


    $loadUser->addBook($author,$title,$isbn);
}

?>