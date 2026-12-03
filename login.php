<?php 
    session_start();
    if (isset($_SESSION["login"])) {
        header("Location: welcome.php");
        exit;
    }

    $errormsg = "";
    if (isset($_SESSION["error"])) {
        $errormsg = $_SESSION["error"];
        unset($_SESSION["error"]);
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <link href="lab11style.css" rel="stylesheet">
    </head>

    <body>
        <section>
            <h1>Login</h1>
        <?=$errormsg;?>
        <hr>
        <fieldset>
        <form method="post" action="authenticate.php">
            <label for="user">Username:</label>
            <input name="user" id="user" type="text" class="text-input" required></input>
            <br>
            <label for="pass">Password:</label>
            <input name="pass" id="pass" type="password" class="text-input" required></input>
            <br>
            <input type="submit" name="login" value="Login"></input>
        </form>
        </fieldset>
        <hr>
        <a href="registration.php"><button class="blue">Click here to register</button></a>
        </section>
    </body>
</html>