<?php
    include '../model.php';
    
    $loadUser = new Config();

if(isset($_POST['name'])){
    $userid = $_POST['userid'];
    $name = $_POST['name'];
    $status = $_POST['status'];
    $classinput = $_POST['classinput'];
    $email = $_POST['email'];
    

    $loadUser->updateMembers($userid,$name,$status,$classinput,$email);
    
}

?>