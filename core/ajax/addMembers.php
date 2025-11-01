<?php
    include '../model.php';
    
    $loadUser = new Config();


if(isset($_POST['name'])){

    $name = $_POST['name'];
    $status = $_POST['status'];
    $class = $_POST['classinput'];
    $email = $_POST['email'];


    $loadUser->addMembers($name,$status,$class,$email);
}

?>