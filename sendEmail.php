<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Include PHPMailer v5.1
require_once('PHPMailer_v5.1/class.phpmailer.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = htmlspecialchars($_POST['name']);
    $lastName  = htmlspecialchars($_POST['lastname']);
    $mobile    = htmlspecialchars($_POST['mobile']);
    $email     = htmlspecialchars($_POST['email']);
    $message   = htmlspecialchars($_POST['message']);

    // Use PHPMailer v5.1
    $mail = new PHPMailer();

    try {
        // Server settings for v5.1
        $mail->IsSMTP();
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'ssl';
        $mail->Host = 'smtp.gmail.com';
        $mail->Port = 465;
        $mail->Username = 'leads@innothoughts.com'; 
        $mail->Password = 'iqglxlavevybyrfs';

        // Recipients (v5.1 method names)
        $mail->SetFrom('leads@innothoughts.com', 'Website Contact Form');
        // $mail->AddAddress('vijayashejale1999@gmail.com', 'Vijaya Shejale');
        $mail->AddAddress('info@innothoughts.com', 'Vijaya Shejale');

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->AddReplyTo($email, $firstName);
        }

        // Content (v5.1 method names)
        $mail->IsHTML(true);
        $mail->Subject = 'New Contact Form Submission';
        $mail->Body = "
            <h3>Contact Form Submission</h3>
            <p><b>First Name:</b> $firstName</p>
            <p><b>Last Name:</b> $lastName</p>
            <p><b>Mobile:</b> $mobile</p>
            <p><b>Email:</b> $email</p>
            <p><b>Message:</b> $message</p>
        ";

        // Send email (v5.1 method name)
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