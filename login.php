<?php 
    session_start();
    // if (isset($_SESSION["login"])) {
    //     header("Location: account.php");
    //     exit;
    // }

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
    </head>

    <body>
        <section>
            <h1>Login</h1>
        <?=$errormsg;?>
        <hr>
        <fieldset>
            <h2>member login temporary</h2>
        <form method="post" action="member_authenticate.php">
            <label for="email">Email:</label>
            <input name="email" id="email" type="text" class="text-input" required></input>
            <br>
            <label for="password">Password:</label>
            <input name="password" id="password" type="password" class="text-input" required></input>
            <br>
            <input type="submit" name="login" value="Login"></input>
        </form>
        </fieldset>
        <hr>
        <a href="registration.php"><button class="blue">Click here to register</button></a>
        </section>
    </body>
</html>