<?php
include 'conn.php'; // DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email   = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $phone   = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

    // Validate required fields
    if ($name && $email && $message) {
        $query = "INSERT INTO `enquiries`(`name`, `email`, `phone`, `message`) 
                  VALUES ('$name','$email','$phone','$message')";

        if (mysqli_query($conn, $query)) {
            echo "success";
        } else {
            echo "error: " . mysqli_error($conn);
        }
    } else {
        echo "invalid";
    }
} else {
    echo "invalid request";
}
?>
