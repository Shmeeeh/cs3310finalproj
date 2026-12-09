<?php
    // start, because we will be setting the session
    session_start();
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
    if ($_SESSION["privilege"] !== "Member") {
        header("Location: account.php");
        exit;
    }

    // basic database setup
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $id = $_SESSION["account"]["MemberID"];

    if (($_POST["submit"] ?? "")!== "history") {
        $stmt = $conn->prepare("SELECT BookID, BookName, Author, BookDate, DueDate FROM CurrentBooks WHERE MemberID  = ? ORDER BY DueDate");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
    }
    else {
        $stmt = $conn->prepare("SELECT TransactionDate, BookName, Author, TimesRenewed, DueDate, DateReturned FROM TransactionHistory  WHERE MemberID = ? ORDER BY TransactionID");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
    }

    function currentBooks($res) {
        $books = mysqli_fetch_all($res, MYSQLI_ASSOC);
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
                <h4>$title</h4>
                <p>$author, $date</p>
                <p>Due $dueOn</p></div>";
        }
    }

    function history($res, $Head) {
        print ("<table>\n");
        if ($Head) {
            print ("<tr>\n");
            while ($fieldinfo = mysqli_fetch_field($res))
                printf("<td><b>$fieldinfo->name</b></td>");
            print ("</tr>\n");
        }
        while ($row = $res->fetch_assoc()) {
            print ("<tr>\n");
            $columns = array_keys($row);
            foreach ($columns as $column) {
                print ("<td>{$row[$column]}</td>");
            }
            print ("</tr>\n");
        }
        print ("</table>\n");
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
        <h2>Welcome, <b><?=$_SESSION["account"]["Name"]?></b>!</h2>
        <main>
        <section class="book-info">
            <h3>Borrow History</h3>
            <hr>
            <form method="post">
                <button type="submit" name="submit" value="current" class="blue">View Current Books</button>
                <button type="submit" name="submit" value="history" class="blue">View Entire History</button>
            </form>
            <div class="books">
                
                <?php if (($_POST["submit"] ?? "")!== "history") {
                    echo 
                    '<div class="grid">';
                        currentBooks($res);
                    }
                    else {
                        echo
                        '<div class="table">';
                        history($res, true);
                    }?>
                </div>
            </div>
        </section>
        <section class="account-info">
            <h3>Account Info</h3>
            <hr>
            <ul>
                <li><b>Name: </b><?=$_SESSION["account"]["Name"]?></li>
                <li><b>Email: </b><?=$_SESSION["account"]["Email"]?></li>
                <li><b>Phone #: </b><?=$_SESSION["account"]["Phone"]?></li>
                <li><b>Address: </b><?=$_SESSION["account"]["Address"]?></li>
                <li><b>Member ID: </b><?=$_SESSION["account"]["MemberID"]?></li>
                <li><b>Fines Owed: </b>$<?=$_SESSION["account"]["Fines"]?></li>
                <li><b>Current Books: </b><?=$_SESSION["account"]["Outstanding"]?></li>
            </ul>
            <hr>
            <a href="edit_account.php">Edit Info</a>
        </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</p>
        </footer>
    </body>
</html>