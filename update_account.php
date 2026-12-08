<?php
    session_start();

    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
    //employees aren't allowed to change info directly
    if ($_SESSION["privilege"] !== "Member") {
        header("Location: account.php");
        exit;
    }

    // basic databse setup
    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_POST["password"] !== $_POST["password2"]) {
        $_SESSION["error"] = "Passwords do not match. Please try again.";
        header("Location: edit_account.php");
        exit;
    }

    $email = $_POST['email'];
    $name = $_POST["name"];
    $password = $_POST['password'];
    $address = $_POST["address"];
    $phone = $_POST["phone"];

    $sanitized_e = filter_var($email, FILTER_SANITIZE_EMAIL);
    $sanitized_p = filter_var($password, FILTER_SANITIZE_STRING);
    $sanitized_n = filter_var($name, FILTER_SANITIZE_STRING);
    $sanitized_a = filter_var($address, FILTER_SANITIZE_STRING);
    $sanitized_ph = filter_var($phone, FILTER_SANITIZE_STRING);

    //disallowing unsanitized characters, and allowing user to fix it
    if ($name !== $sanitized_n || $email !== $sanitized_e || $password !== $sanitized_p || $address !== $sanitized_a || $phone !== $sanitized_ph) {
        $_SESSION["error"] = "Your input contains invalid characters. Please try again.";
        header("Location: edit_account.php");
        exit;
    }

    $id = $_SESSION["account"]["MemberID"];

    if ($password === "") {
        $stmt = $conn->prepare("UPDATE Member SET Email = ?, Name = ?, Address = ?, Phone = ? WHERE MemberID = ?");
        $stmt->bind_param("ssssi", $sanitized_e, $sanitized_n, $sanitized_a, $sanitized_ph, $id);
        $stmt->execute();
    }
    else {
        $stmt = $conn->prepare("UPDATE Member SET Email = ?, Name = ?, Address = ?, Phone = ?, Password = ? WHERE MemberID = ?");
        $stmt->bind_param("sssssi", $sanitized_e, $sanitized_n, $sanitized_a, $sanitized_ph, $sanitized_p, $id);
        $stmt->execute();
    }

    //updating session account since database was changed
    $stmt = $conn->prepare("select * from MemberView where MemberID = ?");
    $stmt->bind_param("i", $id);

    $stmt->execute();
    $res = $stmt->get_result();
    $account = $res->fetch_assoc();
    if ($_SESSION["privilege"] === "Member") {
        $_SESSION['account'] = $account;
    }

    $stmt->close();
    $conn->close();
    header("Location: member_account.php");
?>