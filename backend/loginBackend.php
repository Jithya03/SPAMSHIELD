<?php

$conn = new mysqli('localhost', 'root', '', 'spam');

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
} else {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "INSERT INTO login_details (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$password')";
    if($conn->query($sql) === TRUE) {
        echo 'Details stored';
    } else {
        echo 'Error: ' . $sql . '<br>' . $conn->error;
    }
}

?>
