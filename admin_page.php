<?php
// start, because we will be setting the session
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
if ((!isset($_SESSION['privilege']) or ($_SESSION['privilege'] != "Admin"))) {
    header("Location: index.php");
    exit;
}

function display_db_table($tablename, $connect)
{
    $query = "SELECT * FROM $tablename";
    display_db_query($query, $connect, True, 2);
}
function display_db_query($query, $connect, $Head, $Border)
{
    echo "<h2>The query is: $query</h2>";
    echo "<h2>The result for this query is as follows:</h2>";
    $result = mysqli_query($connect, $query);
    print ("<center>");
    print ("<table border=$Border>\n");
    if ($Head) {
        print ("<tr>\n");
        while ($fieldinfo = mysqli_fetch_field($result))
            printf("<td><b>$fieldinfo->name</b></td>");
        print ("</tr>\n");
    }
    while ($row = $result->fetch_assoc()) {
        print ("<tr>\n");
        $columns = array_keys($row);
        foreach ($columns as $column) {
            print ("<td>{$row[$column]}</td>");
        }
        print ("</tr>\n");
    }
    print ("</table>\n");
    print ("</center>");
}



// include("displayDBQueryField.inc");
$message = "No query.";

// basic database setup
include("database_info.inc");
$conn = mysqli_connect($server, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $query = $_POST['table'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Account Manager</title>
    <link rel="stylesheet" href="catalog_style.css">
    <script src="catalog_script.js" defer></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Libre+Caslon+Condensed:ital,wght@0,400..700;1,400..700&family=Roboto+Slab:wght@100..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <h1>Account</h1>
        <nav>
            <ul>
                <a href="index.php">
                    <li class="nav">Home</li>
                </a>
                <a href="about.php">
                    <li class="nav">About</li>
                </a>
                <a href="catalog.php">
                    <li class="nav">Catalog</li>
                </a>
                <a href="account.php">
                    <li class="nav">Account</li>
                </a>
                <a href="logout.php">
                    <li class="nav">Log Out</li>
                </a>
            </ul>
        </nav>
    </header>
    <main>
        <div>
            <?php
                display_db_table($query, $conn);
            ?>
        </div>
    </main>
    <footer>
        <p>© 2026 Maple Leaf Library</a></p>
    </footer>
</body>

</html>