<?php
    if(isset($_COOKIE['logset'])) {
        unset($_COOKIE['logset']); 
        setcookie('logset', '', -1); 
    }
    
    $url = parse_url($_SERVER['REQUEST_URI']);
    $url = explode('/', $url['path']); 
?>

    <?php
        ob_start();
        include "core/config.php";
        include "includes/header.php";
        include "core/model.php";
    ?>

<?php
    if(isset($_POST['username']) && isset($_POST['password'])){
        $loadUser = new Config();
        $username = $loadUser->checkInput($_POST['username']);
        $password=$loadUser->checkInput(hash('sha256', $_POST["password"]));
        try {
            $result = $loadUser->login($username,$password);
            if($result){
                $tokenset=$loadUser->tokenSet($username);
                header("Location:login.php");
                setcookie("logset", $tokenset, time()+3600*24);
                
                ob_end_flush();
            }
                else
            {
                $_SESSION['error_message'] = "Felhasználónév/jelszó nem megfelelő! Kérjen segítséget.";
            }

        } catch(Expression $e){
            $_SESSION['error_message'] = $e->getMessage();
        }

    }
?>




<div class="login-container">
    <div class="form-box">
        <form action="" class="login-form" method="post">
            <label for="name"><span style="background-color: lightgrey; padding: 3px; border-radius: 5px;">Felhasználónév:</span></label>
            <input type="text" name="username" id="name" placeholder="Felhasználónév" required>
            <label for="psw"><span style="background-color: lightgrey; padding: 3px; border-radius: 5px;" >Jelszó:</span></label>
            <input type="password" name="password" id="psw" placeholder="Jelszó" required>
            <button type="submit" class="submit-login">Belépés</button>
        </form>

    </div>
</div>
    
    


<?php
    include "includes/footer.php";
?>
