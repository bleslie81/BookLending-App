<?php
    include '../model.php';
    
    $loadUser = new Config();

if(isset($_POST['authors'])){
    $bookid = $_POST['booksid'];
    $author = $_POST['authors'];
    $title = $_POST['titles'];
    $isbn = $_POST['isbns'];
    
    
    $loadUser->updateBook($bookid,$author,$title,$isbn);
    
}

?>