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
    
    $cart = $_SESSION["cart"];
    $memberId = $_SESSION["member"]["MemberID"];
    $libId = $_SESSION["ill"];

    if ($_SESSION["privilege"] === "Admin") {
        $empId = $_SESSION["account"]["EmployeeID"];
        $stmt = $conn->prepare("INSERT INTO BookLog (MemberID, BookID, EmployeeID, LibraryID) VALUES (?, ?, ?, ?)");
        foreach($cart as $book) {
            $bookId = $book["BookID"];
            $stmt->bind_param("iiii", $memberId, $bookId, $empId, $libId);
            $stmt->execute();
        }
    }
    else {
        $stmt = $conn->prepare("INSERT INTO BookLog (MemberID, BookID, LibraryID) VALUES (?, ?, ?)");
        foreach($cart as $book) {
            $bookId = $book["BookID"];
            $stmt->bind_param("iii", $memberId, $bookId, $libId);
            $stmt->execute();
        }
    }
    
    //updating session account since database was changed
    $stmt = $conn->prepare("select * from MemberView where MemberID = ?");
    $stmt->bind_param("i", $memberId);

    $stmt->execute();
    $res = $stmt->get_result();
    $account = $res->fetch_assoc();
    if ($_SESSION["privilege"] === "Member") {
        $_SESSION['account'] = $account;
    }

    $stmt->close();
    $conn->close();

    header("Location: checkout.php");
?>