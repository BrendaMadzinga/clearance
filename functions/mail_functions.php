<?php
require 'config_email.php';
require 'vendor/autoload.php';

function sendClearanceEmail($department, $studentId, $basketText = '') {
    global $con;
    
    // Get student details
    $query = "SELECT email, firstName, lastName FROM students WHERE regNumber='$studentId'";
    $result = mysqli_query($con, $query);
    
    if (!$result || mysqli_num_rows($result) == 0) {
        error_log("Student not found: $studentId");
        return false;
    }
    
    $student = mysqli_fetch_assoc($result);
    $to = $student['email'];
    $name = $student['firstName'] . ' ' . $student['lastName'];
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;
        
        // Recipients
        $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
        $mail->addAddress($to, $name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "Clearance Update: $department Department";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #f8f9fa; padding: 15px; text-align: center; }
                .content { padding: 20px; }
                .footer { margin-top: 20px; font-size: 0.9em; color: #6c757d; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Zimbabwe Open University Clearance System</h2>
                </div>
                <div class='content'>
                    <h3>Dear $name,</h3>
                    <p>Your <strong>$department</strong> clearance status has been updated to <span style='color: #28a745; font-weight: bold;'>Cleared</span>.</p>";
        
        if (!empty($basketText) && $basketText != 'no issue') {
            $message .= "<p><strong>Note:</strong> $basketText</p>";
        }
        
        $message .= "
                    <p>You can check your full clearance status by logging into the student portal.</p>
                </div>
                <div class='footer'>
                    <p>This is an automated message. Please do not reply directly to this email.</p>
                    <p>© " . date('Y') . " University Name. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
        
        $mail->Body = $message;
        
        // Plain text version for non-HTML mail clients
        $mail->AltBody = "Dear $name,\n\nYour $department clearance status has been updated to Cleared.\n\n" . 
                         (!empty($basketText) ? "Note: $basketText\n\n" : "") . 
                         "You can check your full clearance status by logging into the student portal.\n\n" .
                         "This is an automated message. Please do not reply directly to this email.";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>