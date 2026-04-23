<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Include PHPMailer v5.1
require_once('PHPMailer_v5.1/class.phpmailer.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer();

    try {
        // Server settings
        $mail->IsSMTP();
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = 'ssl';
        $mail->Host       = 'smtp.gmail.com';
        $mail->Port       = 465;
        $mail->Username   = 'leads@innothoughts.com'; 
        $mail->Password   = 'iqglxlavevybyrfs';

        // Recipients
        $mail->SetFrom('leads@innothoughts.com', 'Website Contact Us Form');
        $mail->AddAddress('vijayashejale1999@gmail.com', 'Vijaya Shejale'); // <-- where the mail will go

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->AddReplyTo($email, $name);
        }

        // Content
        $mail->IsHTML(true);
        $mail->Subject = 'New Contact Us Form Submission';
        $mail->Body = "
            <h3>Contact Us Form Submission</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Message:</b> $message</p>
        ";

        if ($mail->Send()) {
            echo json_encode([
                "type" => "success",
                "message" => "Your message has been sent successfully!"
            ]);
            exit;
        } else {
            echo json_encode([
                "type" => "danger",
                "message" => "Mailer Error: " . $mail->ErrorInfo
            ]);
            exit;
        }

    } catch (Exception $e) {
        echo json_encode([
            "type" => "danger",
            "message" => "Exception: " . $e->getMessage()
        ]);
        exit;
    }
}
?>