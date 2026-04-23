<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require_once('PHPMailer_v5.1/class.phpmailer.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = htmlspecialchars($_POST['firstname']);
    $lastName  = htmlspecialchars($_POST['lastname']);
    $email     = htmlspecialchars($_POST['email']);
    $phone     = htmlspecialchars($_POST['phone']);
    $subject   = htmlspecialchars($_POST['subject']);
    $message   = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer();

    try {
        $mail->IsSMTP();
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'ssl';
        $mail->Host = 'smtp.gmail.com';
        $mail->Port = 465;
        $mail->Username = 'leads@innothoughts.com';
        $mail->Password = 'aegidhvpcsidkgzn';

        $mail->SetFrom('leads@innothoughts.com', 'Partners Form');
        $mail->AddAddress('vmshejale@gmail.com', 'Vishal Shejale');

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->AddReplyTo($email, $firstName . ' ' . $lastName);
        }

        $mail->IsHTML(true);
        $mail->Subject = 'New Partners Form Submission';
        $mail->Body = "
            <h3>Partners Form Submission</h3>
            <p><b>First Name:</b> $firstName</p>
            <p><b>Last Name:</b> $lastName</p>
            <p><b>Email:</b> $email</p>
            <p><b>Phone:</b> $phone</p>
            <p><b>Subject:</b> $subject</p>
            <p><b>Message:</b> $message</p>
        ";

        if ($mail->Send()) {
            echo json_encode([
                "type" => "success",
                "message" => "Your message has been sent successfully!"
            ]);
        } else {
            echo json_encode([
                "type" => "danger",
                "message" => "Mailer Error: " . $mail->ErrorInfo
            ]);
        }

    } catch (Exception $e) {
        echo json_encode([
            "type" => "danger",
            "message" => "Exception: " . $e->getMessage()
        ]);
    }
}