<?php 
    session_start();
    
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $max = 5;
    $fines = 0;
    $overdue = 0;

    $msg = "";

    $stmt = null;

    //prevent errors when called later when not logged in
    $current = [];
    $member = [];

    if (isset($_SESSION["login"])) {
        //$member var is needed so that both admins and members can check books out
        if ($_SESSION["privilege"] === "Member") {
            $member = $_SESSION["account"];
        }    
    }
    else {
        $msg = "<p>To check out books online, please <a href='login.php'>log in</a> to your account!</p><br>
        <p>If you don't have an account, you can register in person at our front desk.</p>";
    }

    if (!isset($_POST["submit"])) {
        $_POST["title"] = "";
        $_POST["author"] = "";
        $_POST["genre"] = "";
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        //submitting for checkout. gets cart goes to page that inserts data
        if ($_POST["submit"] === "submit") {
            $_SESSION["ill"] = $_POST["ill"] ?? "0";
            $_SESSION["cart"] = json_decode($_POST["cart"], true) ?? [];
            $_SESSION["member"] = json_decode($_POST["member-data"], true) ?? [];
            header("Location: insert_transaction.php");
            exit;
        }
        //submitting to search. prepares query and retains existing cart/member data
        //using $member and passing through post instead of $_SESSION var so admin doesn't
        //retain member info if they change pages
        elseif ($_POST["submit"] === "search") {
            $_SESSION["cart"] = json_decode($_POST["cart"], true) ?? [];
            $search_title = "%" . $_POST["title"] . "%";
            $search_author = "%" . $_POST["author"] . "%";
            $search_genre = "%" . $_POST["genre"] . "%";

            $order = $_POST["order"];
            if ($_POST["order"] === "none") {
                $order = "BookID";
            }
            $stmt = $conn->prepare("SELECT * FROM BookView WHERE Name LIKE ? AND Author LIKE ? AND Genre LIKE ? ORDER BY $order;");
            $stmt->bind_param("sss", $search_title, $search_author, $search_genre);
            $stmt->execute();
            $res = $stmt->get_result();
            $books = mysqli_fetch_all($res, MYSQLI_ASSOC);
            $member = json_decode($_POST["member-data"], true);
        } 
        //admin submitting member id to check out. sets $member to row returned from query
        elseif ($_POST["submit"] === "enterId") {
            $id = (int) $_POST["memberId"];
            $stmt = $conn->prepare("SELECT * FROM MemberView WHERE MemberID = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $member = $res->fetch_assoc();
        }
    }
    if (($_POST["submit"] ?? "") !== "search") {
        //Don't need to bind since there's no user input
        $sql = "SELECT * FROM BookView;";
        $res = mysqli_query($conn, $sql);
        $books = mysqli_fetch_all($res, MYSQLI_ASSOC);
    }

    //getting member's current books
    if (!empty($member)) {
        $stmt = $conn->prepare("SELECT * FROM CurrentBooks where MemberId = ?");
        $stmt->bind_param("i", $member["MemberID"]);
        $stmt->execute();
        $res = $stmt->get_result();
        $current = mysqli_fetch_all($res, MYSQLI_ASSOC);

        $stmt = $conn->prepare("SELECT COUNT(*) FROM OverdueBooks where MemberId = ?");
        $stmt->bind_param("i", $member["MemberID"]);
        $stmt->execute();
        $res = $stmt->get_result();
        $overdue = mysqli_fetch_all($res, MYSQLI_ASSOC)[0]["COUNT(*)"];

        $outstanding = $member["Outstanding"];
        $max = 5 - $member["Outstanding"];
        $fines = $member["Fines"];

        //different message cases
        if ($_SESSION["privilege"] === "Member") {
            if ($max > 0) {
                $msg = "<p>You currently have $outstanding books checked out. This means you can check out a maximum of $max more book(s).</p>";
            }
            if ($max === 0) {
                $msg = "<p>You currently have the maximum number of books checked out. Please return your books to check out more.</p>";
            }
            {
            if ($overdue > 0) {
                $msg = "<p>You currently have $overdue overdue book(s). Return them all to check out more.</p>";
            }
            }
            if ($fines > 0) {
                $msg = "<p>You currently owe a fine of $$fines. To check out books, you must pay the fine in full.</p>";
            }
        }
        elseif ($_SESSION["privilege"] === "Admin"){
            if ($max > 0) {
                $msg = "<p>Member currently has $outstanding books checked out. This means they can check out a maximum of $max more book(s).</p>";
            }
            if ($max === 0) {
                $msg = "<p>Member currently has the maximum number of books checked out. Please have them return their books to check out more.</p>";
            }
            {
            if ($overdue > 0) {
                $msg = "<p>Member currently has $overdue overdue book(s). They cannot check out more until they are returned.</p>";
            }
            }
            if ($fines > 0) {
                $msg = "<p>Member currently owes a fine of $$fines. To check out books, their fine must be paid in full.</p>";
            }
        }

    }

    //getting genres for genre list
    $sql = "SELECT DISTINCT Genre FROM BookView;";
    $res = mysqli_query($conn, $sql);
    $genres = mysqli_fetch_all($res, MYSQLI_ASSOC);

    //cart doesn't stay in session if it's an employee, but it does for members
    if (!isset($_SESSION["cart"]) || empty($member)) {
        $_SESSION["cart"] = [];
    }

    //echo json_encode($books);
    mysqli_close($conn);
    if ($stmt !== null) {
        $stmt->close();
    }
    

    //creates a <div> with information for a given book row
    function createBookInfo($row, $max, $fines, $overdue, $current, $member) {
        $title = $row["Name"];
        $author = $row["Author"];
        $date = substr($row["Date"], 0, 4);
        $id = $row["BookID"];
        $cover = "bookImages/$id.jpeg";
        $genre = $row["Genre"];

        //different cases where the add button might be disabled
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
        }

        foreach($current as $book) {
            if ($book["BookID"] === (int) $id) {
                $disabled = true;
                break;
            }
        }

        $disabled = $disabled || count($_SESSION["cart"]) >= $max;

        echo "<div class='book'>
        <img src='$cover' alt='Cover of $title by $author'>
        <h3>$title</h3>
        <p>$author, $date</p>
        <p><i>$genre</i></p>";

        if (!empty($member) && ($fines <= 0) && ($max > 0) && ($overdue <= 0)) {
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
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/catalog_style.css">
        <script src="catalog_script.js" defer></script>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="page">
        <header>
            <h1>Library Catalog</h1>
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
            <form method="post" autocomplete="off" id="search-form">
                <div class="search-div">
                    <label for="search-title">Title:</label>
                    <input name="title" type="text" id="search-title" value=<?=$_POST["title"]?>>
                </div>
                <div class="search-div">
                    <label for="search-author">Author:</label>
                    <input name="author" type="text" id="search-author" value=<?=$_POST["author"]?>>
                </div>
                <div class="search-div">
                    <label for="search-genre">Genre:</label>
                    <input list="genres" name="genre" type="text" id="search-genre" value=<?=$_POST["genre"]?>>
                    <datalist id="genres">
                    <?php foreach ($genres as $genre) {
                        $option = $genre["Genre"];
                        echo "<option value=". "\"" . $option . "\"" . "></option>";
                    }?>
                </div>
                <div class="search-div">
                    <div>
                        <label for="order">Order By:</label>
                        <select id="order" name="order">
                            <option value="none" selected id="none">None</option>
                            <option value="Name">Title</option>
                            <option value="Author">Author</option>
                            <option value="Date">Date</option>
                        </select>
                    </div>
                        <button type="button" name="clear" id="search-clear">Clear</button>
                        <button type="submit" name="submit" value="search" id="search-button" class="blue">Search</button>
                </div>
                <input type="hidden" id="search-cart-data" name="cart" data-id="<?= htmlspecialchars(json_encode($_SESSION["cart"])); ?>">
                <input type="hidden" id="search-current-data" name="current" data-id="<?= htmlspecialchars(json_encode($current)); ?>">
                <input type="hidden" id="member-data" name="member-data" value="<?=htmlspecialchars(json_encode($member));?>">
            </form>
            <form method="post" autocomplete="off" id="submit-form">
                <div class="book-grid" data-id="<?= htmlspecialchars(json_encode($books)); ?>" id="books">
                    <?php foreach($books as $row) {
                        createBookInfo($row, $max, $fines, $overdue, $current, $member);
                    }
                    ?>
                </div>
                <div class="checkout-column">
                    <div hidden id="max" data-id='<?=5 - $member["Outstanding"]?>'></div>
                    <div class="cart-message">
                        <h2><?php if (!empty($member)) {
                            echo "<h2>" . $member["Name"] . "'s Books</h2>";
                        } elseif (isset($_SESSION["login"])) {
                            echo "<h2> Enter Member's ID:</h2>
                            <input name='memberId' id='memberId' type='text' required>
                            <button name='submit' type='submit' id='submit' value='enterId' class='blue'>Enter</button>";
                        }
                        else {
                            echo "<h2>Checkout<h2>";
                        } ?></h2>
                        <ul id="current-books">
                            <?php if (!empty($member)) {
                                foreach($current as $row) {
                                $title = $row["BookName"];
                                $author = $row["Author"];
                                echo "<li>$title by $author</li>";
                                }
                            }?>
                        </ul>
                        <?=$msg?>
                    </div>
                    <div class="cart">
                        <?php if (!empty($member)) {
                        echo '<h2>Cart</h2>';
                        }?>
                        <ul id="cart-list">
                        </ul>
                        <input type="hidden" id="cart-data" name="cart" data-id="<?= htmlspecialchars(json_encode($_SESSION["cart"])); ?>">
                        <input type="hidden" id="member-data" name="member-data" value="<?=htmlspecialchars(json_encode($member));?>">
                    </div>

                    <div class="submit">
                        <?php if (isset($_SESSION["privilege"])) {
                        if ($_SESSION["privilege"] === "Admin" && !(empty($member))) {
                            echo '<label for="ill">ID for ILL (blank for none):</label>
                            <input name="ill" type="text" id="ill" value="">';
                        }}?>
                        <div>
                        <button id="reset" name="reset" type="reset" formnovalidate
                        <?php if (empty($member)) {
                                echo "hidden";
                            }?>>Remove All</button>
                        <button name="submit" type="submit" id="submit" value="submit" class="blue"
                        <?php if (!isset($_SESSION["cart"]) || count($_SESSION["cart"]) < 1) {
                            echo "disabled ";
                            }
                            if (empty($member)) {
                                echo "hidden";
                            }
                        ?>
                      >Check Out</button></div>
                    </div>
                </div>
            </form>
        <footer>
            <p>© 2026 Maple Leaf Library</p>
        </footer>
    </div>
    </body>
</html>
