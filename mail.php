<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'php_mailer/Exception.php';
require 'php_mailer/PHPMailer.php';
require 'php_mailer/SMTP.php';

$recipient_address = trim("tatkun@gmail.com"); // Replace with the actual recipient email

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'waytoadmissions21@gmail.com'; // Your SMTP email
        $mail->Password   = 'lgle pkre mzzy sebw'; // Use App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->isHTML(true);
        $mail->CharSet    = 'UTF-8';

        // Get form type
        $mail_type = isset($_POST['mail_type']) ? trim($_POST['mail_type']) : '';

        if (!$mail_type) {
            echo json_encode(['status' => false, 'message' => 'Form type not provided.']);
            exit;
        }

        // Common Fields
        $name    = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_STRING);
        $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone   = filter_var($_POST['phone'] ?? '', FILTER_SANITIZE_NUMBER_INT);
        $message = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_STRING);

        // Validate
        if (!$name || strlen($name) < 2) {
            throw new Exception("Name must be at least 2 characters.");
        }
        if (!$email) {
            throw new Exception("Valid email is required.");
        }
        // Phone validation only if not 'contact_form'
        if ($mail_type !== 'contact_form') {
            if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
                throw new Exception("Phone number must be between 10 and 15 digits.");
            }
        }

        $extra_fields = "";

        // Handle specific form types
        if ($mail_type === 'admission_form') {
            $dob          = filter_var($_POST['dob'] ?? '', FILTER_SANITIZE_STRING);
            $gender       = filter_var($_POST['gender'] ?? '', FILTER_SANITIZE_STRING);
            $qualification= filter_var($_POST['qualification'] ?? '', FILTER_SANITIZE_STRING);
            $address      = filter_var($_POST['address'] ?? '', FILTER_SANITIZE_STRING);

            $extra_fields = "
                <p><strong>Date of Birth:</strong> $dob</p>
                <p><strong>Gender:</strong> $gender</p>
                <p><strong>Qualification:</strong> $qualification</p>
                <p><strong>Address:</strong> $address</p>";
        } elseif ($mail_type === 'enquiry_form') {
            $subject = filter_var($_POST['subject'] ?? '', FILTER_SANITIZE_STRING);
            $extra_fields = "<p><strong>Subject:</strong> $subject</p>";
        } elseif ($mail_type === 'contact_form') {
            $position = filter_var($_POST['position'] ?? '', FILTER_SANITIZE_STRING);
            $resume   = $_FILES['resume'] ?? null;

            $extra_fields = "<p><strong>Position Applied For:</strong> $position</p>";

            if ($resume && $resume['error'] === 0) {
                $mail->addAttachment($resume['tmp_name'], $resume['name']);
            }
        }

        // Define Email Subject
        $mail_subject = match ($mail_type) {
            'admission_form' => 'New Admission Form Submission',
            'enquiry_form'   => 'New Enquiry Form Submission',
            'contact_form'    => 'New Contact Application',
            default          => 'New Form Submission'
        };

        // Email Body
        $mail_body = "
            <h2>New Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            $extra_fields
            <p><strong>Message:</strong> " . (!empty($message) ? nl2br($message) : 'N/A') . "</p>
        ";

        // Set Email Headers
        $mail->setFrom('no-reply@yourdomain.com', 'Admission Portal');
        $mail->addAddress($recipient_address);
        $mail->Subject = $mail_subject;
        $mail->Body    = $mail_body;

        // Send the mail
        if ($mail->send()) {
            echo json_encode(['status' => true, 'message' => "Your message has been sent successfully!"]);
        } else {
            throw new Exception("Mail could not be sent.");
        }
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => false, 'message' => "Method not allowed"]);
}
