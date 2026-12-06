<?php
    // start, because we will be setting the session
    session_start();

    // basic databse setup
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    // mysqli_select_db($connect, $database);

    // make new variables
    $email = $_POST['email'];
    $password = $_POST['password'];

    // sanitize here:
    // $sanitized_e = $email;
    // $sanitized_p = $password;

    $sanitized_e = filter_var($email, FILTER_SANITIZE_EMAIL);
    $sanitized_p = filter_var($password, FILTER_SANITIZE_STRING);

    // prepare and bind
    if ($_POST["login"] === "employee") {
        $stmt = $conn->prepare("select * from EmployeeView where (Email=? and Password=?);");
    }
    else {
        $stmt = $conn->prepare("select * from MemberView where (Email=? and Password=?);");
    }
    
    $stmt->bind_param("ss", $sanitized_e, $sanitized_p);

    // execute query
    $stmt->execute();
    $res = $stmt->get_result();

    // should interpret it as a single array (i.e. $member['Email'] = "email@is.here")
    $account = $res->fetch_assoc();

    $stmt->close();
    $conn->close();

    if ($account) {
        $_SESSION['login'] = TRUE;
        $_SESSION['account'] = $account;
        if ($_POST["login"] === "Employee") {
            $_SESSION['privilege'] = "Admin";
        }
        else {
            $_SESSION['privilege'] = "Member";
        }
        header('Location: account.php');
    }
    else {
        $_SESSION["error"] = "Invalid credentials, please try again.";
        header('Location: index.php');
    }
?>