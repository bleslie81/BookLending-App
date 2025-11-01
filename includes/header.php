<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/iziToast.min.css">
</head>
<body class="sign">
<nav>
    <div class="nav-image">
        <img src="assets/img/login-image.jpg" alt="" style="width: 6rem;">
    </div>
    <div class="nav-text">
        Könyvkölcsönzés-nyilvántartó<br> rendszer
    </div>
    
    <?php if(isset($_COOKIE['logset'])): ?>
        <div class="nav-menu" id="nav-menu" style="font-size: x-large; cursor: pointer;">
        <img src="/library/assets/img/librarian.jpg" alt="" class="profile-pic">
            <i class="fa-solid fa-arrow-down-short-wide" id="nav-menu"></i>
            <div class="dialog-menu" id="dialog-menu">
                <ul>
                    <li style="padding-bottom: 5px;"> 
                        <a href="login.php">
                            <i class="fa-solid fa-house" style="padding-right: 5px;"></i>
                            Fõmenü
                        </a>    
                    </li>
                    <li style="padding-bottom: 5px;"> 
                        <a href="data.php">
                            <i class="fa-solid fa-database" style="padding-right: 9px; padding-left: 3px;"></i>
                            Adatok
                        </a>    
                    </li>
                    <li>
                        <i class="fa-solid fa-person-through-window"></i>
                        <a href="logout.php" onclick="return confirm('Biztosan kilépsz?');">
                            Kilépés
                        </a>    
                    </li>
                </ul>
            </div>
        </div>
    <?php endif; ?>
    <div class="nav-image">
        <img src="assets/img/login-image.jpg" alt="" style="width: 6rem;">
    </div>
</nav>