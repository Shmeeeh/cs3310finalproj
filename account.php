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

    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        //renewing or returning books from the current book list
        if ($_POST["submit"] === "renew") {
            $id = (int) $_POST["id"];
            $stmt = $conn->prepare("UPDATE BookLog SET TimesRenewed = TimesRenewed + 1 WHERE TransactionID = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            header("Location: account.php");
            exit;
        }
        elseif ($_POST["submit"] === "return") {
            $id = (int) $_POST["id"];
            $date = date("Y-m-d");
            $stmt = $conn->prepare("UPDATE BookLog SET DateReturned = ? WHERE TransactionID = ?");
            $stmt->bind_param("si", $date, $id);
            $stmt->execute();
            header("Location: account.php");
            exit;
        }
        else {
            $instruction = "";
            $superappend = ";";
            $count = 0;
            $t = true;
            $b = true;
            $m = true;

            //handling different table cases, so it won't filter by an id that doesn't occur in the table
            switch ($_POST['table']) {
                case "TransactionHistory":
                    $instruction = "SELECT * FROM TransactionHistory";
                    $superappend = " ORDER BY TransactionID;";
                    break;
                case "BookView":
                    $instruction = "SELECT * FROM BookView";
                    $t = false;
                    $m = false;
                    break;
                case "OverdueBooks":
                    $instruction = "SELECT * FROM OverdueBooks";
                    $superappend = " ORDER BY TransactionID;";
                    break;
                case "CurrentILL":
                    $instruction = "SELECT * FROM CurrentILL";
                    $superappend = " ORDER BY TransactionID;";
                    break;
                case "EmployeeView":
                    $instruction = "SELECT * FROM EmployeeView";
                    $t = false;
                    $b = false;
                    $m = false;
                    break;
                case "MemberView":
                    $instruction = "SELECT * FROM MemberViewNoPasswords";
                    $t = false;
                    $b = false;
                    break;
                case "ProviderView":
                    $instruction = "SELECT * FROM ProviderView";
                    $t = false;
                    $b = false;
                    $m = false;
                    break;
                default:
                    $instruction = "SELECT * FROM CurrentBooks";
                    $superappend = " ORDER BY TransactionID;";
            }
            if ($_POST['transactionId'] !== "" && $t) {
                $instruction .= " WHERE TransactionID ="  . $_POST['transactionId'];
                $count++;
            }
            if ($_POST['memberId'] !== "" && $m) {
                if ($count > 0) {
                    $instruction .= " AND";
                }
                else {
                   $instruction .= " WHERE";
                }
                $instruction .= " MemberID = " . $_POST['memberId'];
                $count++;
            }
            if ($_POST['bookId'] !== "" && $b) {
                if ($count > 0) {
                    $instruction .= " AND";
                }
                else {
                   $instruction .= " WHERE";
                }
                $instruction .= " BookID = " . $_POST['bookId'];
            }
            $stmt = $conn->prepare($instruction . $superappend);
        }
        $stmt->execute();
        $res = $stmt->get_result();
    }
    else {
        $stmt = $conn->prepare("SELECT * FROM CurrentBooks ORDER BY TransactionID;");
        $stmt->execute();
        $res = $stmt->get_result();
    }

    // basic database setup
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    //prints table. adds buttons for current book list
    function echo_table($res, $Head) {
        echo ("<table>\n");
        if ($Head) {
            echo ("<tr>\n");
            while ($fieldinfo = mysqli_fetch_field($res))
                echo("<td><b>$fieldinfo->name</b></td>");
            if (($_POST["table"] ?? "CurrentBooks") === "CurrentBooks") {
                echo ("<td><b>Renew</b></td>
                <td><b>Return</b></td>");
            }
            echo ("</tr>\n");
        }
        while ($row = $res->fetch_assoc()) {
            echo ("<tr>\n");
            $columns = array_keys($row);
            foreach ($columns as $column) {
                echo ("<td>{$row[$column]}</td>");
            }
            if (($_POST["table"] ?? "CurrentBooks") === "CurrentBooks") {
                $id = $row["TransactionID"];
                echo "<form method='post' id='renew-$id'>";
                if ($row["TimesRenewed"] < 2) {
                    echo "<td><button type='submit' name='submit' value='renew' class='blue'>Renew</button></td>";
                }
                echo "<td><button type='submit' name='submit' value='return' class='blue'>Return</button></td>
                <input type='hidden' name='id' value='$id'></form>";
                echo "<script>
                document.getElementById('renew-$id').addEventListener('submit', (e) => {
                    if (!confirm('Are you sure you want to update this transaction?')) {
                        e.preventDefault();
                    }
                });
                </script>";
            }
            echo ("</tr>\n");
        }
        echo ("</table>\n");
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Account Manager</title>
        <link rel="stylesheet" href="styles/style.css">
        <link rel="stylesheet" href="styles/account_style.css">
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
        <section>
            <h3>Admin View</h3>
            <div>
                <a href="registration.php"><button class="blue">Register New Member</button></a>
                <a href="add_book.php"><button class="blue">Add New Book</button></a>
            </div>
            <hr>
            <Form Method="post" id="search">
                <div class="input-div">
                    <label for="table">View Table:</label>
                    <select name="table" id="table" required>
                        <Option value="CurrentBooks" <?php if (($_POST["table"] ?? "") === "CurrentBooks") echo "selected"; ?>>Current Books</Option>
                        <Option value="OverdueBooks" <?php if (($_POST["table"] ?? "") === "OverdueBooks") echo "selected"; ?>>Overdue Books</Option>
                        <Option value="CurrentILL" <?php if (($_POST["table"] ?? "") === "CurrentILL") echo "selected"; ?>>Current ILLs</Option>
                        <Option value="TransactionHistory" <?php if (($_POST["table"] ?? "") === "TransactionHistory") echo "selected"; ?>>Transaction History</Option>
                        <Option value="BookView" <?php if (($_POST["table"] ?? "") === "BookView") echo "selected"; ?>>Books</Option>
                        <Option value="EmployeeView" <?php if (($_POST["table"] ?? "") === "EmployeeView") echo "selected"; ?>>Employees</Option>
                        <Option value="MemberView" <?php if (($_POST["table"] ?? "") === "MemberView") echo "selected"; ?>>Members</Option>
                        <Option value="ProviderView" <?php if (($_POST["table"] ?? "") === "ProviderView") echo "selected"; ?>>Providers</Option>
                    </select>
                </div>
                <div class="input-div">
                    <label for="transactionId">Filter by Transaction ID:</label>
                    <input Type="text" Name="transactionId" id="transactionId" Value="">
                </div>
                <div class="input-div">
                    <label for="transactionId">Filter by Member ID:</label>
                    <input Type="text" Name="memberId" id="memberId" Value="">
                </div>
                <div class="input-div">
                    <label for="transactionId">Filter by Book ID:</label>
                    <input Type="text" Name="bookId" id="bookId" Value="">
                </div>
                <button type="reset" name="clear" class="gray">Clear</button>
                <button Type="submit" Name="submit" class="blue">Show Result</button>
            </Form>
        <?php echo_table($res, true);?>
        </section>
        </main>
        <footer>
            <p>© 2026 Maple Leaf Library</p>
        </footer>
    </body>
</html>