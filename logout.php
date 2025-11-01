<?php
    include "core/config.php";
    include "core/model.php";
?>

<?php
    $loadUser = new Config();

    $deltoken = $loadUser->logout('library');

    if($deltoken){
        header('Location: index.php');
    }
?>