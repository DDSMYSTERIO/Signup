<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {

            $_SESSION["user_id"] = $row["id"];
            $_SESSION["name"]    = $row["fullname"];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "<script>
                alert('Incorrect password');
                window.location='index.html';
            </script>";
        }

    } else {
        echo "<script>
            alert('User not found');
            window.location='index.html';
        </script>";
    }
}
?>