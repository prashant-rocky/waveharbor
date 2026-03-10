<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "waveharbor";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO subscribe (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {

        // Redirect to thank you page
        header("Location: thankyou.html");
        exit();

    } else {
        echo "Something went wrong.";
    }

    $stmt->close();
}

$conn->close();

?>