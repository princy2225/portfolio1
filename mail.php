<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';
if(isset($_POST["send"]))
{    
require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';
$name=$_POST["name"];
$email=$_POST["email"];
$phone=$_POST["phone"];
$subject=$_POST["subject"];
$message=$_POST["message"];
}

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'mandaliaprincy123@gmail.com';                     //SMTP username
    $mail->Password   = 'kfbt zdoj haho upjh';                               //SMTP password
    $mail->SMTPSecure = 'TLS';            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom($_POST["email"], 'Mailer');
    $mail->addAddress('mandaliaprincy123@gmail.com', 'Admin');     //Add a recipient
    $mail->addAddress('ellen@example.com');               //Name is optional
   
    //Attachments
    $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Contact Me';
    $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
    <p><b>Name :</b>$name</p>
    <p><b>Email :</b>$email</p>
    <p><b>Phone :</b>$phone</p>
    <p><b>Subject :</b>$subject</p>
    <p><b>Message :</b>$message</p>;
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo "<script>
    Swal.fire({
  title: "Hey",
  text: "Thanks for contact me. I will get back to you shortly.",
  icon: "success",
});
</script>";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>