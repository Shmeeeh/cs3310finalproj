<?php
    // start, because we will be setting the session
    session_start();
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
    //only employees can add books
    if ($_SESSION["privilege"] !== "Admin") {
        header("Location: member_account.php");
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
        <title>Add Book</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/login_style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body class="page">
        <header>
            <h1>Add Book</h1>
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
            <h2>Add Book</h2>
                <?=$errormsg?>
            <hr>
            <form method="post" action="insert_book.php" enctype="multipart/form-data">
                <div class="input">
                    <label for="name">Book Name:</label>
                    <input name="name" id="name" type="text" class="text-input" autocomplete="off" required></input>
                </div>
                <div class="input">
                    <label for="isbn">ISBN:</label>
                    <input name="isbn" id="isbn" type="text" class="text-input" autocomplete="off"></input>
                </div>
                <div class="input">
                    <label for="genre">Genre:</label>
                    <input name="genre" id="genre" type="text" class="text-input" autocomplete="off" required></input>
                </div>
                <div class="input">
                    <label for="author">Author:</label>
                    <input name="author" id="author" type="text" class="text-input" autocomplete="off"></input>
                </div>
                 <div class="input">
                    <label for="date">Date:</label>
                    <input name="date" id="date" type="date" class="text-input" autocomplete="off"></input>
                </div>
                <div class="input">
                    <label for="copies">Copies:</label>
                    <input name="copies" id="copies" type="number" class="text-input" autocomplete="off" required min="0"></input>
                </div>
                <div class="input">
                    <label for="provider">Provider ID:</label>
                    <input name="provider" id="provider" type="number" class="text-input" autocomplete="off" required min="0"></input>
                </div>
                <div class="input">
                    <label for="location">Location:</label>
                    <input name="location" id="location" type="text" class="text-input" autocomplete="off"></input>
                </div>
                <div class="input">
                    <label for="restricted">Restricted:</label>
                    <input name="restricted" id="restricted" type="checkbox" class="text-input" autocomplete="off"></input>
                </div>
				<div class="input">				
					<label for="image">Book cover image:</label>
					<input type="file" id="image" name="myImage" accept="image/*" required />
				</div>
                <div class="buttons">
                    <button type="submit" name="submit" class="blue save">Submit</button>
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
