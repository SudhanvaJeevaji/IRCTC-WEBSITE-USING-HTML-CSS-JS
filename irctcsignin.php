<?php
// Connect to MySQL
$conn = mysqli_connect('localhost', 'root', 'root', 'project 6_data');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['sb'])) {
    $Full_Name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $Email_Address = mysqli_real_escape_string($conn, $_POST['email']);
    $Phone_Number = mysqli_real_escape_string($conn, $_POST['phone']);
    $Create_Password = mysqli_real_escape_string($conn, $_POST['password']);
    $Confirm_Password = mysqli_real_escape_string($conn, $_POST['confirm']);
    $Gender = mysqli_real_escape_string($conn, $_POST['gender']);

    // 🔁 Replace 'register' with your actual table name
    $query = "INSERT INTO register (Full_Name, Email_Address, Phone_Number, Create_Password, Confirm_Password, Gender) VALUES ('$Full_Name', '$Email_Address', '$Phone_Number', '$Create_Password', '$Confirm_Password', '$Gender')";

    if (mysqli_query($conn, $query)) {
        echo "Record inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>