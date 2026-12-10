<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Error variables
$nameErr = $emailErr = $phoneErr = $subjectErr = $messageErr = '';
$name = $email = $phone = $subject = $message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $formType = $_POST['form_type'] ?? 'contact';

    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $subject = htmlspecialchars(trim($_POST['subject'] ?? 'New Enquiry'));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    $hasError = false;

    // ✅ Name Validation
    if (empty($name)) {
        $nameErr = "Name is required";
        $hasError = true;
    } elseif (!preg_match("/^[a-zA-Z\s.'-]{2,30}$/", $name)) {
        $nameErr = "Enter a valid name";
        $hasError = true;
    }

    // ✅ Email Validation
    if (empty($email)) {
        $emailErr = "Email is required";
        $hasError = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        $hasError = true;
    }

    // ✅ Phone Validation
    if (empty($phone)) {
        $phoneErr = "Phone number is required";
        $hasError = true;
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $phoneErr = "Enter valid 10-digit phone number";
        $hasError = true;
    }

    // ✅ Subject Validation
    if (empty($subject)) {
        $subjectErr = "Subject is required";
        $hasError = true;
    }

    // ✅ Message Validation
    if (empty($message)) {
        $messageErr = "Message is required";
        $hasError = true;
    }

    // ✅ SEND EMAIL IF NO ERROR
    if (!$hasError) {

        $mail = new PHPMailer(true);

        try {
           $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'shivampal.hovermedia@gmail.com';
            $mail->Password   = 'fhltoiupggjbnzeg'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('shivampal.hovermedia@gmail.com', 'Aman Hospital');
            $mail->addAddress('aman_hospital@yahoo.com', 'Aman Hospital Enquiry');

            $mail->isHTML(true);
            $mail->Subject = ($formType == 'home')
                ? "New Home Page Enquiry – Aman Hospital"
                : "New Contact Page Enquiry – Aman Hospital";

            $mail->Body = "
                <h2>New Enquiry Received – Aman Hospital</h2>
                <table border='1' cellspacing='0' cellpadding='8'>
                    <tr><td><b>Form</b></td><td>" . ucfirst($formType) . "</td></tr>
                    <tr><td><b>Name</b></td><td>{$name}</td></tr>
                    <tr><td><b>Email</b></td><td>{$email}</td></tr>
                    <tr><td><b>Phone</b></td><td>{$phone}</td></tr>
                    <tr><td><b>Subject</b></td><td>{$subject}</td></tr>
                    <tr><td><b>Message</b></td><td>{$message}</td></tr>
                </table>
                <p><b>Website:</b> Aman Hospital</p>
            ";

            $mail->send();
            header("Location: thankyou.php");
            exit();

        } catch (Exception $e) {

            header("Location: error-404.php");
            exit();
        }
    }
}
?>
