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
    $sanitized_e = filter_var($email, FILTER_SANITIZE_EMAIL);
    $sanitized_p = filter_var($password, FILTER_SANITIZE_STRING);
    // prepare and bind
    $stmt = $connect->prepare("select * from Employee where (email=? and password=?);");
    $stmt->bind_param("ss", $sanitized_e, $sanitized_p);

    // execute query
    $stmt->execute();
    $res = $stmt->fetch();

    // should interpret it as a single array (i.e. $member['Email'] = "email@is.here")
    $member = mysqli_fetch_assoc($res, MYSQLI_ASSOC);

    $stmt->close();
    $connect->close();

    if ($result) {
        $_SESSION['login'] = TRUE;
        $_SESSION['name'] = $member['Name'];
        header('Location: account.php');
    }
    else {
        $_SESSION["error"] = "Invalid credentials, please try again.";
        header('Location: login.php');
    }
?>