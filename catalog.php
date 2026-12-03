<?php 
    session_start();

    // if (!isset($_SESSION["login"])) {
    //     header("location: index.php");
    //     exit;
    // }

    $outstanding = $_SESSION["account"]["Outstanding"];
    $fines = $_SESSION["account"]["Fines"];

    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_POST["submit"] === "submit") {
            $_SESSION["first"] = $_POST["first"] ?? "";
            $_SESSION["last"] = $_POST["last"] ?? "";
            $_SESSION["email"] = $_POST["email"] ?? "";
            $_SESSION["cart"] = json_decode($_POST["cart"], true) ?? [];

            header("Location: checkout.php");
        }
        elseif ($_POST["submit"] === "search") {
            $_SESSION["cart"] = json_decode($_POST["cart"], true) ?? [];
            $search_title = "%" . $_POST["title"] . "%";
            $search_author = "%" . $_POST["author"] . "%";
            $order = $_POST["order"];
            if ($_POST["order"] === "none") {
                $order = "BookID";
            }
            $stmt = $conn->prepare("SELECT * FROM BookView WHERE Name LIKE ? AND Author LIKE ? ORDER BY $order;");
            $stmt->bind_param("ss", $search_title, $search_author);
            $stmt->execute();
            $res = $stmt->get_result();
            $books = mysqli_fetch_all($res, MYSQLI_ASSOC);
        } 
    }
    else {
        //Don't need to bind since there's no user input
        $sql = "SELECT * FROM BookView ORDER BY Date;";
        $res = mysqli_query($conn, $sql);
        $books = mysqli_fetch_all($res, MYSQLI_ASSOC);
    }

    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    //echo json_encode($books);
    mysqli_close($conn);
    

    //This function creates a <div> with information at a given index in a book array
    function createBookInfo($row) {
        $title = $row["Name"];
        $author = $row["Author"];
        $date = substr($row["Date"], 0, 4);
        $id = $row["BookID"];
        $cover = "bookImages/$id.jpeg";

        $disabled = false;
        $restricted = $row["Restricted"];
        $unavailable = ($row["Available"] < 1);

        if (isset($_SESSION["cart"])) {
            foreach ($_SESSION["cart"] as $cartItem) {
                if ($cartItem["BookID"] === $id) {
                    $disabled = true;
                    break;
                }
            }
            $disabled = $disabled || count($_SESSION["cart"]) >= 5;
        }

        echo "<div class='book'>
        <img src='$cover' alt='Cover of $title by $author'>
        <h3>$title</h3>
        <p>$author, $date</p>";

        if (isset($_SESSION["login"])) {
            echo "
            <button type='button' id='add-$id' name='add' value='$id' formnovalidate ";
            if ($disabled || $restricted || $unavailable) {
                echo "disabled";
            }
            if ($restricted) {
                echo ">Restricted";
            }
            elseif ($unavailable) {
                echo ">Unavailable";
            }
            else {
                echo ">Add";
            }
            echo "</button>";
        }
        echo "</div>";
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Library Catalog</title>
        <link rel="stylesheet" href="catalog_style.css">
        <script src="catalog_script.js" defer></script>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body>
        <header>
            <h1>Library Catalog</h1>
            <nav>
                <ul>
                    <a href="#"><li class="nav">Home</li></a>
                    <a href="#"><li class="nav">About</li></a>
                    <a href="catalog.php"><li class="nav">Catalog</li></a>
                    <a href="#"><li class="nav">Account</li></a>
                    <a href="logout.php"><li class="nav">Log Out</li></a>
                </ul>
            </nav>
        </header>
        <main>
            <form method="post" autocomplete="off" id="search-form">
                <div class="search-div">
                    <label for="search-title">Title:</label>
                    <input name="title" type="text" id="search-title">
                </div>
                <div class="search-div">
                    <label for="search-author">Author:</label>
                    <input name="author" type="text" id="search-author">
                </div>
                <div>
                    <label for="order">Order By:</label>
                    <select id="order" name="order">
                        <option value="none" selected>None</option>
                        <option value="Name">Title</option>
                        <option value="Author">Author</option>
                        <option value="Date">Date</option>
                        <option value="Genre">Genre</option>
                    </select>
                </div>
                <button type="submit" name="submit" value="search" id="search-button">Search</button>
                <input type="hidden" id="search-cart-data" name="cart" data-id="<?= htmlspecialchars(json_encode($_SESSION["cart"])); ?>">
            </form>
            <form method="post" autocomplete="off" id="submit-form">
                <div class="book-grid" data-id="<?= htmlspecialchars(json_encode($books)); ?>" id="books">
                    <?php foreach($books as $row) {
                        createBookInfo($row);
                    }
                    ?>
                </div>
                <div class="checkout-column">
                    <div class="contact">
                        <h2>Contact</h2>
                        <div class="input">
                            <label for="first">First Name:</label>
                            <input type="text" id="first" name="first" required>
                        </div>
                        <div class="input">
                            <label for="last">Last Name:</label>
                            <input type="text" id="last" name="last" required>
                        </div>
                        <div class="input">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required>
                        </div> 
                    </div>
                    <div class="cart">
                        <h2>Cart</h2>
                        <h4><i>(Maximum of 5)</i></h4>
                        <ul id="cart-list">
                        </ul>
                        <input type="hidden" id="cart-data" name="cart" data-id="<?= htmlspecialchars(json_encode($_SESSION["cart"])); ?>"?>
                    </div>
                    <div class="submit">
                        <button id="reset" name="reset" type="reset" formnovalidate>Remove All</button>
                        <button name="submit" type="submit" id="submit" value="submit" 
                        <?php if (!isset($_SESSION["cart"]) || count($_SESSION["cart"]) < 1) {
                            echo "disabled";
                        }
                        ?>>Check Out</button>
                    </div>
                </div>
            </form>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</a></p>
        </footer>
    </body>
</html>
