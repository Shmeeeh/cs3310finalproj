<?php
    session_start();

    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
    //only employees can register members
    if ($_SESSION["privilege"] !== "Admin") {
        header("Location: member_account.php");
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
        header("Location: registration.php");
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
        header("Location: registration.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO Member (Name, Email, Password, Address, Phone) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $sanitized_n, $sanitized_e, $sanitized_p, $sanitized_a, $sanitized_ph);
    $stmt->execute();

    $stmt->close();
    $conn->close();
    header("Location: account.php");
?>