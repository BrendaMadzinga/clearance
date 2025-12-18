<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../vendor/phpmailer/phpmailer/src/Exception.php';
    require '../vendor/phpmailer/phpmailer/src/PHPMailer.php';
    require '../vendor/phpmailer/phpmailer/src/SMTP.php';

    include("../connect.php");
    
    $reg = $_GET['id'];
    $table = $_GET['tbl'];

    $check = mysqli_query($con, "SELECT * FROM $table WHERE regNumber ='$reg' AND basket=''");
    $count = mysqli_num_rows($check);

    if ($count == 1) {
        $studentData = mysqli_fetch_assoc($check);

        // Fetch student's email from the students table
        $studentEmailQuery = mysqli_query($con, "SELECT email FROM students WHERE regNumber ='$reg'");
        $studentEmailData = mysqli_fetch_assoc($studentEmailQuery);
        $studentEmail = $studentEmailData['email']; // Assuming the column in the students table storing email is 'email'

        $update = mysqli_query($con, "UPDATE $table SET status='1', basket='' WHERE regNumber ='$reg'");
        if ($update) {
            // Sending email using PHPMailer
            $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host = 'mail.rygel.co.zw'; // SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = 'info@rygel.co.zw'; // SMTP username
                $mail->Password = 'Python@012'; // SMTP password
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                //Recipient
                $mail->setFrom('infoe@rygel.co.zw', 'ZOU Finance Department');
                $mail->addAddress($studentEmail); // Email address fetched from the database

                //Content
                $mail->isHTML(true);
                $mail->Subject = 'Student Cleared';
                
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
                    <h3>Dear $reg,</h3>
                    <p>Your Finance department<strong>$department</strong> clearance status has been updated to <span style='color: #28a745; font-weight: bold;'>Cleared</span>.</p>";
        
        if (!empty($basketText) && $basketText != 'no issue') {
            $message .= "<p><strong>Note:</strong> $basketText</p>";
        }
        
        $message .= "
                    <p>You can check your full clearance status by logging into the student portal.</p>
                </div>
                <div class='footer'>
                    <p>This is an automated message. Please do not reply directly to this email.</p>
                    <p>© " . date('Y') . " Zimbabwe Open University. All rights reserved.</p>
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
                echo '<script>alert("Student Cleared Successfully. Email sent."); window.location="router.php?id=' . $table . '";</script>';
            } catch (Exception $e) {
                echo '<script>alert("Student Cleared Successfully. Email could not be sent. Error: ' . $mail->ErrorInfo . '"); window.location="router.php?id=' . $table . '";</script>';
            }
        } else {
            echo '<script>alert("Student Not Cleared. Try Again!!"); window.location="router.php?id=' . $table . '";</script>';
        }
    } else {
        echo '<script>alert("Error!!!! Student has uncleared issues"); window.location="router.php?id=' . $table . '";</script>';
    }
?>