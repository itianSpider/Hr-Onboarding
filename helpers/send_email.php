<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('../libs/PHPMailer/src/PHPMailer.php');
require_once('../libs/PHPMailer/src/SMTP.php');
require_once('../libs/PHPMailer/src/Exception.php');


function sendEmail($to, $subject, $body, $cc = null, $bcc = null) {
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'anis.rehman8701@gmail.com'; 
        $mail->Password = 'xnoa eytv qiid hjmm';  
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('anis.rehman8701@gmail.com', 'HR Onboarding');
        $mail->addAddress($to);

        if ($cc) {
            if (is_array($cc)) {
                foreach ($cc as $ccEmail) {
                    $mail->addCC($ccEmail);
                }
            } else {
                $mail->addCC($cc);
            }
        }

        if ($bcc) {
            if (is_array($bcc)) {
                foreach ($bcc as $bccEmail) {
                    $mail->addBCC($bccEmail);
                }
            } else {
                $mail->addBCC($bcc);
            }
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return 'sent';
    } catch (Exception $e) {
        return 'failed: ' . $mail->ErrorInfo;
    }
}