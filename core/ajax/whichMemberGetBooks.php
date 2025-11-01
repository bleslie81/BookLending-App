<?php
    include '../model.php';
    
    $loadUser = new Config();


if(isset($_POST['id'])){

    $id = $_POST['id'];


    $loadUser->whichMemberGetBooks($id);
}

?>