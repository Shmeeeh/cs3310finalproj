<?php 
    session_start();
    if (isset($_SESSION["login"])) {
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
        <title>Login</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/login_style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body class="page">
        <header>
            <h1>Login</h1>
            <nav>
                <ul>
                    <a href="index.php"><li class="nav">Home</li></a>
                    <a href="about.php"><li class="nav">About</li></a>
                    <a href="catalog.php"><li class="nav">Catalog</li></a>
                    <a href="account.php"><li class="nav">Account</li></a>
                </ul>
            </nav>
        </header>
        <main class="content">
            <section>
            <h2>Login</h2>
                <?=$errormsg?>
            <hr>
            <form method="post" action="authenticate.php">
                <div class="input">
                    <label for="email">Email:</label>
                    <input name="email" id="email" type="text" class="text-input" required autocomplete="off"></input>
                </div>
                <div class="input">
                    <label for="password">Password:</label>
                    <input name="password" id="password" type="password" class="text-input" required autocomplete="off"></input>
                </div>
                <div class="buttons">
                    <button type="submit" name="login" value="member" class="blue">Member Login</button>
                    <button type="submit" name="login" value="employee" class="blue">Employee Login</button>
                </div>
            </form>
            <hr>
            <p>Don't have an account? Visit the front desk to register!</p>
            </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</a></p>
        </footer>
    </body>
</html>