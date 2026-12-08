<?php
    // start, because we will be setting the session
    session_start();
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    // basic database setup
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $id = $_SESSION["account"]["MemberID"];
    $books = [];

    if (($_POST["submit"] ?? "")!== "history") {
        $stmt = $conn->prepare("SELECT BookID, BookName, Author, BookDate, DueDate FROM CurrentBooks WHERE MemberID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $books = mysqli_fetch_all($res, MYSQLI_ASSOC);
    }

    function createSummary($books) {
        foreach($books as $book) {
            $id = $book["BookID"];
            $title = $book["BookName"];
            $author = $book["Author"];
            $cover = "bookImages/$id.jpeg";
            $date = substr($book["BookDate"], 0, 4);

            $dueDate = $book["DueDate"];
            $dueOn = DateTimeImmutable::createFromFormat('Y-m-d', $dueDate);
            $dueOn = $dueOn->format("F j, Y");

            echo "<div class='book'>
                <img src='$cover' alt='Cover of $title by $author'>
                <h3>$title</h3>
                <p>$author, $date</p>
                <p>Due $dueOn</p></div>";
        }
    }

    mysqli_close($conn);
    if ($stmt !== null) {
        $stmt->close();
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Account Manager</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/member_style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    </head>
    <body class="page">
        <header>
            <h1>Account</h1>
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
        <main>
        <h2>Welcome, <b><?=$_SESSION["account"]["Name"]?></b>!</p>
        <section>
            <form method="post">
                <button type="submit" name="submit" value="current">View Current Books</button>
                <button type="submit" name="submit" value="history">View Borrow History</button>
            </form>
            <?php if (!isset($_POST["submit"])) {
                
            }?>
            <div class="current">
                <h3>Current Books:</h3>
                <div class="grid">
                <?php createSummary($books);?>
                </div>
            </div>
        </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</a></p>
        </footer>
    </body>
</html>