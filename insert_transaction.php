<?php
    session_start();

    if (!isset($_SESSION["login"]) || !isset($_SESSION["cart"])) {
        header("Location: login.php");
        exit;
    }

    include("database_info.inc");
    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    $stmt = $conn->prepare("INSERT INTO BookLog (MemberID, BookID) VALUES (?, ?)");

    $cart = $_SESSION["cart"];
    $memberId = $_SESSION["account"]["MemberID"];

    foreach($cart as $book) {
        $bookId = $book["BookID"];
        $stmt->bind_param("ii", $memberId, $bookId);
        $stmt->execute();
    }

    //updating session account since database was changed
    $stmt = $conn->prepare("select * from MemberView where MemberID = ?");
    $stmt->bind_param("i", $memberId);

    $stmt->execute();
    $res = $stmt->get_result();
    $account = $res->fetch_assoc();
    $_SESSION['account'] = $account;

    $stmt->close();
    $conn->close();

    header("Location: checkout.php");
?>