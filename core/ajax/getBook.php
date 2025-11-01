<?php
    include '../model.php';
    
    $loadUser = new Config();
    
    
    if(isset($_POST['rebook']) && $_POST['rebook'] == 'igen'){
        $rebook = $_POST['rebook'];
        $getbookid = $_POST['getbookid'];

        $loadUser->getBookSuccess($getbookid,$rebook);
        exit();
    }

    if(isset($_POST['time']) && $_POST['time'] == 0){
        $getbookid = $_POST['getbookid'];

        $loadUser->getBookTimeAdd($getbookid);
        exit();
    }

    if(isset($_POST['userid']) && isset($_POST['bookid'])){
    
    $userid = $_POST['userid'];
    $bookid = $_POST['bookid'];

    $loadUser->getBook($userid,$bookid);
    }

?>