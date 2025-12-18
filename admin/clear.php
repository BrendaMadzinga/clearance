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
                $mail->setFrom('infoe@rygel.co.zw', 'ZOU Admin');
                $mail->addAddress($studentEmail); // Email address fetched from the database

                //Content
                $mail->isHTML(true);
                $mail->Subject = 'Student Cleared';
                $mail->Body = 'The student with registration number ' . $reg . ' has been cleared.';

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