<?php 
    session_start();
?>

<!Doctype HTML>
<html>
    <head>
            <title>About</title>
            <link rel="stylesheet" href="styles/style.css">
            <link rel="stylesheet" href="styles/about_style.css">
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
                    <?php if (isset($_SESSION["login"])) {
                        echo '<a href="logout.php"><li class="nav">Log Out</li></a>';
                    }
                    ?>
                </ul>
            </nav>
        </header>
        <main class="content">
			<div class='box'>
                <h1>About Us</h1>
			    <img src="additional_images/maple_logo.jpeg" alt="Maple leaf logo" width="500" height="300">

                <h4>Located in Plymouth, NH, nestled in the midst of a maple grove, the newly opened Maple Leaf Library has a vast collection of hand-picked books to choose from. Named after our beloved founder, Mr. Maple Leaf, we started this library in 2026 to nurture a love for books in the community.
                We are currently working on expanding our collection, and will soon include other formats such as movies and audiobooks. Through the Maple Street Library,
                you can also obtain books from our other associate libraries using the InterLibrary Loan feature.</h4>
                    <br>
                <h3>Come find us at 1 Maple Street, Plymouth, NH, 03264!</h3>
			</div>
        </main>
    <footer>
        <p>© 2026 Maple Leaf Library</a></p>
    </footer>
    <div>
    </body>
</html>
