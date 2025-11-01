<?php

    include '../model.php';
    
    $loadUser = new Config();

    if (isset($_POST['searchText'])) {
        $searchText = $_POST['searchText'];

        $searchResult = $loadUser->searchText($searchText);
        
        echo '<ul style="background-color:#4C586F; padding:5px;margin-top:0; box-shadow: 0 0 5px gray;  border-radius:3px; list-style:none;">';
        if (!$searchResult) {
            echo 'Nincs találat!';
        } else {
        foreach ($searchResult as $search) {


?>

    <li class="mention-individuals align-middle" style="background-color:#4C586F; color:black; font-size:16px; padding:3px; cursor:pointer;">
        <a href="member.php?id=<?php echo $search['id']; ?>" class="align-middle" style="color:white; display: flex;">
            <div class="mention-name" style="margin-left:3px;"><?php echo $search['name']; ?></div>
            <div> - </div>
            <div class="mention-email" style="margin-left:3px;"><?php echo $search['email']; ?></div>
        </a>

    </li>

    <?php
        }
    }
    echo '</ul>';
}

?>