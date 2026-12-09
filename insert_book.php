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

    $genre = $_POST['genre'];
    $name = $_POST["name"];
    $isbn = $_POST["isbn"];
    $author = $_POST["author"] ?? NULL;
    $date = $_POST["date"] ?? NULL;
    if ($date === "") {
        $date = NULL;
    }
    $copies = $_POST["copies"];
    $provider = $_POST["provider"];
    $location = $_POST["location"];
    $restricted = isset($_POST["restricted"]) ? 1 : 0;

    $sanitized_g = filter_var($genre, FILTER_SANITIZE_STRING);
    $sanitized_n = filter_var($name, FILTER_SANITIZE_STRING);
    $sanitized_i = filter_var($isbn, FILTER_SANITIZE_STRING);
    $sanitized_a = filter_var($author, FILTER_SANITIZE_STRING);
    $sanitized_l = filter_var($location, FILTER_SANITIZE_STRING);

    //disallowing unsanitized characters, and allowing user to fix it
    if ($name !== $sanitized_n || $genre !== $sanitized_g || $isbn !== $sanitized_i || $author !== $sanitized_a || $location !== $sanitized_l) {
        $_SESSION["error"] = "Your input contains invalid characters. Please try again.";
        header("Location: add_book.php");
        exit;
    }
	
	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mimeType = $finfo->file($_FILES['myImage']['tmp_name']);
	if($mimeType === 'image/jpeg'){
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['myImage'])) {
		
		$stmt = $conn->prepare("INSERT INTO Book (Name, Genre, ISBN, Author, Date, Copies, ProviderID, Location, Restricted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("sssssiisi", $sanitized_n, $sanitized_g, $sanitized_i, $sanitized_a, $date, $copies, $provider, $sanitized_l, $restricted);
		
		if($stmt->execute()){
		
		$BookID=$conn->insert_id;
		
		$targetDir = 'bookImages/';
		$fileName = $BookID. '.jpeg';
		$targetFilePath = $targetDir . $fileName;

		if (move_uploaded_file($_FILES['myImage']['tmp_name'], $targetFilePath)) {
			echo "Image uploaded successfully.";
		} else {
			echo "Error uploading image.";
		}}}}
		else{
			$_SESSION["error"] = "Image must be a JPEG.";
			header("Location: add_book.php");
			exit;
		}
	

    $stmt->close();
    $conn->close();
    header("Location: account.php");
?>
