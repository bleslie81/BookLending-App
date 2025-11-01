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
?>

<section class="data-container">
    <div class="grid-container">
        <div class="item1">Alapadatok</div>
        <div class="item2">Username</div>
        <div class="item3">
            <?php
                $username = $loadUser->fetchAdmin();
                echo $username[0]['username'];
            ?>
        </div>
        <div class="item4">Utolsó belépés</div>
        <div class="item5">
            <?php
                $date = $loadUser->fetchAdmin();
                echo $date[0]['date'];
            ?>
        </div>
        <div class="item6">Profilkép</div>
        <div class="item7">
            <?php
                $date = $loadUser->fetchAdmin();
                echo '<img src="'.$date[0]['profilepic'].'"  style="width: 4rem; border-radius: 50%;">';
            ?>
        </div>
    </div>
</section>

<?php
    include "includes/footer.php";
?>