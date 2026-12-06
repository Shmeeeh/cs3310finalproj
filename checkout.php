<?php
    session_start();

    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    $due = date("l\, F jS\, Y", strtotime("+ 2 weeks"));

    if(isset($_SESSION["cart"])) {
        $_SESSION["order"] = $_SESSION["cart"];
        unset($_SESSION["cart"]);
    }

    //This fills the summary grid with the books ordered
    function createSummary() {
        foreach($_SESSION["order"] as $book) {
            $id = $book["BookID"];
            $title = $book["Name"];
            $author = $book["Author"];
            $cover = "bookImages/$id.jpeg";
            $date = substr($book["Date"], 0, 4);
            echo "<div class='book'>
                <img src='$cover' alt='Cover of $title by $author'>
                <h3>$title</h3>
                <p>$author, $date</p></div>";
        }
    }
?>

<!DOCTYPE HTML>
<html>
    <head>
        <title>Library Checkout</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/catalog_style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="checkout-page">
            <header>
                <h1>Library Checkout</h1>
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
            <main class="checkout-body">
                <div class="message">
                    <?php 
                        $name = $_SESSION["account"]["Name"];
                        $email = $_SESSION["account"]["Email"];

                        echo "<p>Hi $name,</p>
                        <p>Thank you for checking out with our library. You will receive an email confirming your book order to <u>$email.</u>
                        Please make sure to return your book(s) on or before <b>$due</b>.</p> 
                        <p>Late returns will be subject to fines. If you have any questions, visit our front desk or contact us at <u>ourlibrary@email.com</u></p>";
                    ?>
                    <p>Click <a href="catalog.php">here</a> to return to the catalog!</p>
                </div>
                <div class="summary"> 
                    <h2>Order Summary:</h2>
                    <div class="summary-grid">
                        <?php if (count($_SESSION["order"]) > 0) {
                            createSummary();
                        }
                        else {
                            echo "<p>No books ordered.</p>";
                        }
                        ?>
                    </div>
                </div>
            </main>
            <footer>
                <p>© 2026 Maple Leaf Library</a></p>
            </footer>
        </div>
    </body>
</html>

