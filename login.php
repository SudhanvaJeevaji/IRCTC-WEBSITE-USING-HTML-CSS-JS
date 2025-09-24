<?php
// Connect to MySQL
$conn = mysqli_connect('localhost', 'root', 'root', 'project 6_data');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['sb'])) {
    $Email_Address = mysqli_real_escape_string($conn, $_POST['email']);
    $Password = mysqli_real_escape_string($conn, $_POST['password']);
    $Remember_Me = mysqli_real_escape_string($conn, $_POST['remember']);

    // 🔁 Replace 'login' with your actual table name
    $query = "INSERT INTO login (Email_Address, Password, Remember_Me) VALUES ('$Email_Address', '$Password', '$Remember_Me')";

    if (mysqli_query($conn, $query)) {
        echo "Record inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>