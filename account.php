<?php
    // start, because we will be setting the session
    session_start();
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
    if ($_SESSION["privilege"] === "Member"){
        header("Location: member_account.php");
        exit;
    }

    // basic database setup
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Account Manager</title>
        <link rel="stylesheet" href="styles/style.css">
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
            <?=$_SESSION["privilege"]?>
        <!-- This upcoming section should only show when session privilege == "Admin", free for now for debug purposes -->
        <section>
            <Form Method="post" Action="admin_page.php">
                <!-- Should likely replace these with the Views, currently query is "SELECT * FROM (choice) -->
                <select name="table" required>
                    <Option>Book</Option>
                    <Option>BookLog</Option>
                    <Option>Employee</Option>
                    <Option>Library</Option>
                    <Option>Member</Option>
                    <Option>Provider</Option>
                </select>
                <Input Type="submit" Name="submit" Value="Show result">
            </Form>
        </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</a></p>
        </footer>
    </body>
</html>