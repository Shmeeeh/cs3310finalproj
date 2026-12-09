<?php 
    session_start();
    
    $errormsg = "";
    if (isset($_SESSION["error"])) {
        $errormsg = $_SESSION["error"];
        unset($_SESSION["error"]);
    }
?>

<!Doctype HTML>
<html>
    <head>
        <title>Home</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/index_style.css">
        <script src="catalog_script.js" defer></script>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="page">
        <header>
            <h1>Maple Leaf Library</h1>
            <nav>
                <ul>
                    <a href="index.php"><li class="nav">Home</li></a>
                    <a href="about.php"><li class="nav">About</li></a>
                    <a href="catalog.php"><li class="nav">Catalog</li></a>
                    <a href="account.php"><li class="nav">Account</li></a>
                    <?php if (isset($_SESSION["login"]))
                        echo '<a href="logout.php"><li class="nav">Log Out</li></a>';
                    ?>
                </ul>
            </nav>
        </header>
        <main class="content">
            <section id="events">
                <h2>Upcoming Events</h2>
                <hr>
                <div class="event">
                    <h4>Knitting Club</h4>
                    <p> Join our Knitting Club. Open to all ages and all proficiency levels. Located in the Conservatory on Floor 2. </p>
                </div>
                <div class="event">
                    <h4>Finger Puppet Making</h4>
                    <p> A fun activity for kids aged 4-10. Make finger puppets using felt, glue, and googly eyes! Followed by a puppet show and snacks. The event will be led by Koa. Located in the Kids Cove on Floor 1.</p>
                </div>
                <hr>
            </section>
            <section id="login">
                <?php
                    if (isset($_SESSION["login"])) {
                        $name = $_SESSION["account"]["Name"];
                        echo "<h2>Logged in as $name</h2>
                        <form method='post' action='logout.php'>
                        <button type='submit' class='blue logout'>Log Out</button>";
                    }
                    else {
                        echo "<h2>Login</h2>
                            $errormsg
                        <hr>
                        <form method='post' action='authenticate.php'>
                            <div class='input'>
                                <label for='email'>Email:</label>
                                <input name='email' id='email' type='email' class='text-input' required autocomplete='off'></input>
                            </div>
                            <div class='input'>
                                <label for='password'>Password:</label>
                                <input name='password' id='password' type='password' class='text-input' required autocomplete='off'></input>
                            </div>
                            <div class='buttons'>
                                <button type='submit' name='login' value='member' class='blue'>Member Login</button>
                                <button type='submit' name='login' value='employee' class='blue'>Employee Login</button>
                            </div>
                        </form>
                        <hr>
                        <p>Don't have an account? Visit the front desk to register!</p>";
                    }
                ?>
            </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</p>
        </footer>
    </div>
    </body>
</html>
