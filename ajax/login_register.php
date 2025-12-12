<?php 

require('../admin/include/essentials.php');
require('../admin/include/db_config.php');
date_default_timezone_set("Asia/Kolkata");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once '../include/PHPMailer-master/src/Exception.php';
require_once '../include/PHPMailer-master/src/PHPMailer.php';
require_once '../include/PHPMailer-master/src/SMTP.php';


/* SEND EMAIL FUNCTION */

function sendMail($email, $token, $type)
{
    if ($type == 'email_confirmation') {
        $page = 'email_confirm.php';
        $subject = "Verify Your StayZy Account";
        $content = "verify your email";
    } else {
        $page = 'reset_password.php';
        $subject = "Reset Your Password - StayZy";
        $content = "reset your password";
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = PHP_MAIL_EMAIL;
        $mail->Password   = PHP_MAIL_PASS;  //16 digit app security password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom(PHP_MAIL_EMAIL, PHP_MAIL_NAME);
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;

        $verifyLink = SITE_URL . "$page?type=$type&email=" . urlencode($email) . "&token=$token";

        $mail->Body = "
            Hi User,<br><br>
            Please click the link below to $content:<br><br>
            <a href='$verifyLink' 
               style='background:#2b7bff;color:white;padding:10px 18px;border-radius:5px;text-decoration:none;'>
               $subject
            </a>
            <br><br>
            If you did not request this, please ignore this email.<br><br>
            Regards,<br>StayZy Team
        ";

        return $mail->send() ? 1 : 0;

    } catch (Exception $e) {
        return 0;
    }
}



/*
 USER REGISTRATION*/

if (isset($_POST['register'])) {

    $data = filteration($_POST);

    if ($data['pass'] != $data['cpass']) {
        echo 'pass_mismatch';
        exit;
    }

    // CHECK EXISTING USER
    $exist = select(
        "SELECT * FROM user_cred WHERE email=? OR phonenum=? LIMIT 1",
        [$data['email'], $data['phonenum']],
        'ss'
    );

    if (mysqli_num_rows($exist) != 0) {
        $u = mysqli_fetch_assoc($exist);

        echo ($u['email'] == $data['email']) 
            ? 'email_already'
            : 'phone_already';

        exit;
    }

    // UPLOAD PROFILE IMAGE
    $img = uploadUserImage($_FILES['profile']);

    if ($img == 'inv_img') { echo "invalid_image"; exit; }
    if ($img == 'upd_failed') { echo "upd_failed"; exit; }

    // GENERATE TOKEN
    $token = bin2hex(random_bytes(16));

    // SEND VERIFICATION EMAIL
    if (!sendMail($data['email'], $token, "email_confirmation")) {
        echo 'mail_failed';
        exit;
    }

    // INSERT USER
    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);

    $q = "INSERT INTO user_cred(name,email,phonenum,profile,address,pincode,dob,password,token)
          VALUES (?,?,?,?,?,?,?,?,?)";

    $values = [
        $data['name'], $data['email'], $data['phonenum'], $img,
        $data['address'], $data['pincode'], $data['dob'],
        $enc_pass, $token
    ];

    echo insert($q, $values, 'sssssssss') ? 1 : 'ins_failed';
}



/* LOGIN */

if (isset($_POST['login'])) {

    $data = filteration($_POST);

    $u_exist = select(
        "SELECT * FROM user_cred WHERE email=? OR phonenum=? LIMIT 1",
        [$data['email_mob'], $data['email_mob']],
        'ss'
    );

    if (mysqli_num_rows($u_exist) == 0) {
        echo 'inv_email_mob';
        exit;
    }

    $u = mysqli_fetch_assoc($u_exist);

    if ($u['is_verified'] == 0) { echo 'not_verified'; exit; }
    if ($u['status'] == 0) { echo 'inactive'; exit; }

    if (!password_verify($data['pass'], $u['password'])) {
        echo 'invalid_pass';
        exit;
    }

    // LOGIN SUCCESS
    session_start();
    $_SESSION['login'] = true;
    $_SESSION['uId'] = $u['id'];
    $_SESSION['uName'] = $u['name'];
    $_SESSION['uPic'] = $u['profile'];
    $_SESSION['uPhone'] = $u['phonenum'];
    $_SESSION['uPincode'] = $u['pincode'];

    echo 1;
}



/* FORGOT PASSWORD*/

if (isset($_POST['forgot_pass'])) {

    $data = filteration($_POST);

    $u_exist = select(
        "SELECT * FROM user_cred WHERE email=? LIMIT 1",
        [$data['email']], 's'
    );

    if (mysqli_num_rows($u_exist) == 0) {
        echo 'inv_email';
        exit;
    }

    $u = mysqli_fetch_assoc($u_exist);

    if ($u['is_verified'] == 0) { echo 'not_verified'; exit; }
    if ($u['status'] == 0) { echo 'inactive'; exit; }

    // CREATE TOKEN
    $token = bin2hex(random_bytes(16));

    // SEND MAIL
    if (!sendMail($data['email'], $token, "account_recovery")) {
        echo 'mail_failed';
        exit;
    }

    // UPDATE TOKEN
    $date = date("Y-m-d");

    mysqli_query($con,
        "UPDATE user_cred SET token='$token', t_expire='$date' WHERE id='$u[id]'"
    );

    echo 1;
}



/* RESET PASSWORD */

if (isset($_POST['recovery_user'])) {

    $data = filteration($_POST);

    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);

    $query = "UPDATE user_cred 
              SET password=?, token=NULL, t_expire=NULL 
              WHERE email=? AND token=?";

    $values = [$enc_pass, $data['email'], $data['token']];

    echo update($query, $values, 'sss') ? 1 : 'failed';
}

?>
