<?php
    if(!isset($_COOKIE['logset'])) {
        header("Location:index.php"); 
    }
?>
<?php
    include "core/config.php";
    include "core/model.php";
    include "includes/header.php";

    $loadUser = new Config();

    $url = parse_url($_SERVER['REQUEST_URI']);
    $url = explode('/', $url['path']); 

    $id = $_REQUEST['id'];
    
?>

<?php
    if(isset($_REQUEST['id'])){

?>

<section class="data-container">
    <div class="grid-container">
        <div class="item1">Alapadatok</div>
        <div class="item2">Felhasználónév</div>
        <div class="item3">
            <?php
                $username = $loadUser->fetchMembersById($id);
                echo $username[0]['name'];
            ?>
        </div>
        <div class="item4">E-mail címe</div>
        <div class="item5">
            <?php
                echo $username[0]['email'];
            ?>
        </div>
    </div>
</section>

<section class="detail-result">
    <div class="detail-result-col">
        <div class="detail-result-book">
            <b>Kikölcsönzött könyvek:</b>    
            <div class="getbook-result">
                <?php
            
                    $prevbooks = $loadUser->whichGetBooks($id);
                    if($prevbooks){
                ?>
                <div style="display: flex; flex-direction: row; background: beige;">
                    <span style="flex-basis: 50%; padding: 2px;">Cím</span>
                    <span style="padding: 2px;">ISBN</span>
                </div>
                <?php
                    foreach($prevbooks as $prevbook){
                ?>
                <div style="display: flex; flex-direction: row; border-bottom: 1px dotted;">
                    <div style="flex-basis: 50%; padding: 2px;"><?php echo $prevbook['title']; ?></div>
                    <div style="padding: 2px;"><?php echo $prevbook['isbn']; ?></div>
                </div>
                <?php
                    }
                    }else{
                        echo 'Még nem kõlcsõnzõtt ki semmit!';
                    }
                ?>
            </div>
        </div>
    </div>
    <div class="detail-result-col">
        <div class="detail-result-book">
            <b>Kölcsönzésben lévõ könyvek:</b>
            <div class="getbook-result">
                <?php
            
                    $prevbooks2 = $loadUser->whichGetBooksOut($id);
                    if($prevbooks2){
                ?>
                <div style="display: flex; flex-direction: row; background: beige;">
                    <span style="flex-basis: 33%; padding: 2px;">Cím</span>
                    <span style="flex-basis: 33%; padding: 2px;">ISBN</span>
                    <span style="flex-basis: 33%; padding: 2px;">Kikölcsönzés ideje</span>
                </div>
                <?php
                    foreach($prevbooks2 as $prevbook){
                ?>
                <div style="display: flex; flex-direction: row; border-bottom: 1px dotted;">
                    <div style="flex-basis: 33%; padding: 2px;"><?php echo $prevbook['title']; ?></div>
                    <div style="flex-basis: 33%; padding: 2px;"><?php echo $prevbook['isbn']; ?></div>
                    <div style="flex-basis: 33%; padding: 2px;"><?php echo $prevbook['date']; ?></div>
                </div>
                <?php
                    }
                    }else{
                        echo 'Még nem kõlcsõnzõtt ki semmit!';
                    }
                ?>
            </div>
        </div>
        <div class="detail-result-book">
            <div class="email-title" style="display: flex; justify-content: space-between;">
                <div>
                    <b>
                        E-mail kiküldése:
                    </b>
                </div>
                <div id="question" >
                    <i class="fa-solid fa-question"></i>
                    <div class="top-question-show" style="box-shadow: 2px 2px grey;">
                        <div class="question-item">
                            Emlékeztetõ e-mail kikūldése kölcsönzésben lévõ könyvek visszahozataláról.
                        </div>
                    </div>
                </div>

            </div>
            <div class="email-send">
                <button >Kūldés</button>
            </div>
        </div>
    </div>
</section>

<?php
    }else{
        echo 'Hiba a linkben.';
    }
?>

<?php
    include "includes/footer.php";
?>