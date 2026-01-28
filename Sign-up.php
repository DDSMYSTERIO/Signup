<?php
include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $email    = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = "SELECT id FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>
            alert('Email already registered');
            window.location='index.html';
        </script>";
        exit();
    }

    // Insert user
    $sql = "INSERT INTO users (fullname, email, password)
            VALUES ('$fullname', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Signup successful! Please login.');
            window.location='index.html';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>