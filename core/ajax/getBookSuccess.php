<?php
    include '../model.php';
    
    $loadUser = new Config();
    
    
    if($_POST['rebook']=='igen'){
        $rebook = $_POST['rebook'];
        $loadUser->getBook($userid,$bookid,$rebook);
    }
    
    $userid = $_POST['userid'];
    $bookid = $_POST['bookid'];

    $loadUser->getBook($userid,$bookid);

?>