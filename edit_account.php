<?php
    // start, because we will be setting the session
    session_start();
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
    //employees aren't allowed to change info directly
    if ($_SESSION["privilege"] !== "Member") {
        header("Location: account.php");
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
        <title>Edit Account</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/login_style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body class="page">
        <header>
            <h1>Edit Account</h1>
            <nav>
                <ul>
                    <a href="index.php"><li class="nav">Home</li></a>
                    <a href="about.php"><li class="nav">About</li></a>
                    <a href="catalog.php"><li class="nav">Catalog</li></a>
                    <a href="account.php"><li class="nav">Account</li></a>
                    <a href="logout.php"><li class="nav">Log Out</li></a>
                </ul>
            </nav>
        </header>
        <main class="content">
            <section class="edit">
            <h2>Edit Account Info</h2>
                <?=$errormsg?>
            <hr>
            <form method="post" action="update_account.php">
                <div class="input">
                    <label for="name">Full Name:</label>
                    <input name="name" id="name" type="text" class="text-input" autocomplete="off" value='<?=$_SESSION["account"]["Name"]?>'></input>
                </div>
                <div class="input">
                    <label for="email">Email:</label>
                    <input name="email" id="email" type="email" class="text-input" autocomplete="off" value='<?=$_SESSION["account"]["Email"]?>'></input>
                </div>
                <div class="input">
                    <label for="phone">Phone #:</label>
                    <input name="phone" id="phone" type="text" class="text-input" autocomplete="off" value='<?=$_SESSION["account"]["Phone"]?>'></input>
                </div>
                <div class="input">
                    <label for="address">Address:</label>
                    <input name="address" id="address" type="text" class="text-input" autocomplete="off" value='<?=$_SESSION["account"]["Address"]?>'></input>
                </div>
                <div class="input">
                    <label for="password">Password:</label>
                    <input name="password" id="password" type="password" class="text-input" autocomplete="off" value=""></input>
                </div>
                <div class="input">
                    <label for="password2">Retype Password:</label>
                    <input name="password2" id="password2" type="password" class="text-input" autocomplete="off" value=""></input>
                </div>
                <div class="buttons">
                    <button type="submit" name="save" class="blue save">Save</button>
                </div>
            </form>
            <hr>
            </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</p>
        </footer>
    </body>
</html>