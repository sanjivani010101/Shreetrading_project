<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Include PHPMailer from your custom folder (no "src")
require 'phpMailer/PHPMailer.php';
require 'phpMailer/SMTP.php';
require 'phpMailer/Exception.php';

// ✅ Use the namespace and correct class instantiation
use phpMailer\PHPMailer\PHPMailer;
use phpMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'] ?? '';
    $last_name  = $_POST['last_name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $phone      = $_POST['phone'] ?? '';
    $message    = $_POST['message'] ?? '';

    try {
        $mail = new PHPMailer(true); // ✅ Class now found and instantiable

        // Enable SMTP debugging if needed
        // $mail->SMTPDebug = 2; 
        // $mail->Debugoutput = 'html';

        // ✅ SMTP config
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'khatalesanjivani@gmail.com';         // ✅ Your Gmail ID
        $mail->Password   = 'rzvl iwup igau hnyk';           // ✅ App password (NOT your Gmail password)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender and recipient
    $mail->setFrom('khatalesanjivani@gmail.com', 'enquiry Form'); /* sender*/
        $mail->addAddress('khatalesanjivani@gmail.com');    // ✅ Your receiving email

        // Content
        $mail->isHTML(false);
        $mail->Subject = 'New Contact Form Submission';
        $mail->Body    = "Name: $first_name $last_name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";

        $mail->send();
        echo "Message sent successfully.";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
