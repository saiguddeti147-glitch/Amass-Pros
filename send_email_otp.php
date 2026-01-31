<link rel="stylesheet" href="auth.css">

<div class="auth-container">
  <div class="auth-form">




use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = "smtp.gmail.com";
$mail->SMTPAuth = true;
$mail->Username = "yourmail@gmail.com";
$mail->Password = "APP_PASSWORD";
$mail->SMTPSecure = "tls";
$mail->Port = 587;

$mail->setFrom("yourmail@gmail.com", "AMASS");
$mail->addAddress($email);
$mail->Subject = "Your OTP";
$mail->Body = "Your OTP is: $otp";

$mail->send();
<div class="auth-media">
    <img src="leaf.jpg">
  </div>
</div>
</div>