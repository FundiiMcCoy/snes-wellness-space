
<?php
header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $subject === '' ||
    $message === ''
) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please complete all fields correctly.'
    ]);
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();

    // Replace with your actual HostAfrica SMTP hostname
    $mail->Host = 'sneswellnessspace.co.za';
    $mail->SMTPAuth = true;
    $mail->Username = 'info@sneswellnessspace.co.za';

    // Store this securely outside public_html
    $mail->Password = getenv('SNES_SMTP_PASSWORD');

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    $mail->setFrom(
        'info@sneswellnessspace.co.za',
        "Sne's Wellness Space"
    );

    $mail->addAddress('info@sneswellnessspace.co.za');

    // Replies go directly to the visitor
    $mail->addReplyTo($email, $name);

    $mail->isHTML(false);
    $mail->Subject = 'Website Enquiry: ' . $subject;

    $mail->Body =
        "New Website Enquiry\n\n" .
        "Name: $name\n" .
        "Email: $email\n" .
        "Subject: $subject\n\n" .
        "Message:\n$message";

    $mail->send();

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been sent.'
    ]);

} catch (Exception $e) {
    error_log('Contact form mail error: ' . $mail->ErrorInfo);

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to send your message. Please try again.'
    ]);
}
