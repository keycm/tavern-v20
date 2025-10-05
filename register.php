<?php
// Start output buffering to catch any stray PHP warnings or errors
ob_start();

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include the necessary files
require_once 'db_connect.php';
require_once 'mail_config.php';

// Manually include the PHPMailer files
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';


$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // --- Validation ---
    if (empty($username) || empty($email) || empty($password)) {
        $response['message'] = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || substr($email, -10) !== '@gmail.com') {
        $response['message'] = 'Invalid email format or not a Gmail address.';
    } elseif (strlen($password) < 6 || !preg_match('/[A-Z]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $response['message'] = 'Password does not meet the requirements.';
    } else {
        // Check if username or email already exists
        $sql_check = "SELECT user_id FROM users WHERE (username = ? OR email = ?) AND deleted_at IS NULL";
        if ($stmt_check = mysqli_prepare($link, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "ss", $username, $email);
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);
            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                $response['message'] = 'Username or Email already taken.';
            }
            mysqli_stmt_close($stmt_check);
        }

        // If no validation errors so far, proceed with insertion and email
        if (empty($response['message'])) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $otp = rand(100000, 999999);
            $otp_expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            $sql_insert = "INSERT INTO users (username, email, password_hash, is_verified, otp, otp_expiry) VALUES (?, ?, ?, 0, ?, ?)";
            if ($stmt_insert = mysqli_prepare($link, $sql_insert)) {
                mysqli_stmt_bind_param($stmt_insert, "sssss", $username, $email, $password_hash, $otp, $otp_expiry);

                if (mysqli_stmt_execute($stmt_insert)) {
                    $mail = new PHPMailer(true);

                    try {
                        //Server settings
                        $mail->isSMTP();
                        $mail->Host       = SMTP_HOST;
                        $mail->SMTPAuth   = true;
                        $mail->Username   = SMTP_USERNAME;
                        $mail->Password   = SMTP_PASSWORD;
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port       = SMTP_PORT;

                        //Recipients
                        $mail->setFrom(SMTP_USERNAME, 'Tavern Publico');
                        $mail->addAddress($email, $username);

                        // Content
                        $mail->isHTML(true);
                        $mail->Subject = 'Your Verification Code - Tavern Publico';
                        $mail->Body    = "<h1>Welcome to Tavern Publico!</h1><p>Your verification code is: <strong>$otp</strong>. This code will expire in 15 minutes.</p>";
                        $mail->AltBody = "Your verification code is: $otp. This code will expire in 15 minutes.";

                        $mail->send();
                        $response['success'] = true;
                        $response['message'] = 'Registration successful! A verification code has been sent to your Gmail address.';
                    } catch (Exception $e) {
                        $response['message'] = "Registration was successful, but the verification email could not be sent. Please contact support. Mailer Error: {$mail->ErrorInfo}";
                        error_log("PHPMailer Error: " . $mail->ErrorInfo);
                    }
                } else {
                    $response['message'] = 'Registration failed. Please try again.';
                }
                mysqli_stmt_close($stmt_insert);
            }
        }
    }
    mysqli_close($link);
} else {
    $response['message'] = 'Invalid request method.';
}

// Clean (erase) any stray output from the buffer
ob_end_clean();

// Now, send the clean JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>