<?php
    if(!isset($_COOKIE['logset'])) {
        header("Location:index.php"); 
    }
    
    $url = parse_url($_SERVER['REQUEST_URI']);
    $url = explode('/', $url['path']); 
?>
<?php
    include "core/config.php";
    include "core/model.php";
    include "includes/header.php";
?>

    <div class="selector-image-left">
        <img src="assets/img/login-image2.jpg" alt="" style="width: 25rem; border-radius: 33px;">
    </div>
    <div class="selector-image-right">
        <img src="assets/img/login-image2.jpg" alt="" style="width: 25rem; border-radius: 33px;">
    </div>

<section>
    <div class="selector-row">
        <div class="selector-content">
            <a href="members.php">
                <div class="select-card">
                    <div class="select-log">
                        <i class="fa-sharp-duotone fa-solid fa-users"></i>
                    </div>
                    <div class="select-title">
                        Tagok
                    </div>
                </div>

            </a>
            <a href="getbooks.php">
            <div class="select-card">
                <div class="select-log">
                    <i class="fa-solid fa-link"></i>
                </div>
                <div class="select-title">
                    Kölcsönzés
                </div>
            </div>
            </a>
            <a href="books.php">
            <div class="select-card">
                <div class="select-log">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div class="select-title">
                    Könyvek
                </div>
            </div>
            </a>
        </div>
    </div>
</section>



<?php
    include "includes/footer.php";
?>