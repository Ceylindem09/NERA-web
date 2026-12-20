<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === "") {
    http_response_code(400);
    exit("Lütfen ad, geçerli e-posta ve mesaj alanlarını kontrol edip tekrar deneyin.");
}

$safeName = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
$safeEmail = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
$kayit = "Tarih: " . date("Y-m-d H:i:s") . PHP_EOL
       . "Ad: " . $name . PHP_EOL
       . "E-posta: " . $email . PHP_EOL
       . "Mesaj: " . $message . PHP_EOL
       . "--------------------" . PHP_EOL;

if (file_put_contents(__DIR__. "/kayitlar.txt", $kayit, FILE_APPEND | LOCK_EX) === false) 
  {    http_response_code(500);
    exit("Kayıt oluşturulamadı.");
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mesajınız gönderildi | NÉRA</title>

  <style>
    * {  box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      background: #f7f3eb;
      color: #5a4d50;
      font-family: Arial, sans-serif;
    }

    .success-card {
      width: min(100%, 560px);
      padding: 48px 36px;
      text-align: center;
      background: #fffdf9;
      border: 1px solid #e6d9d5;
      border-radius: 18px;
      box-shadow: 0 16px 45px rgba(90, 77, 80, 0.10);
    }

    .check {
      width: 64px;
      height: 64px;
      margin: 0 auto 22px;
      display: grid;
      place-items: center;
      border-radius: 50%;
      background: #ebd5d9;
      color: #5a4d50;
      font-size: 32px;
    }

    .brand {
      margin: 0 0 12px;
      letter-spacing: 3px;
      font-family: Georgia, serif;
    }

    h1 {
      margin: 0 0 14px;
      font-family: Georgia, serif;
      font-size: clamp(28px, 6vw, 40px);
      font-weight: 400;
    }

    .message {
      line-height: 1.7;
    }

    .email {
      margin: 24px 0;
      padding: 14px;
      background: #f7f3eb;
      border-radius: 10px;
      overflow-wrap: anywhere;
    }

    a {
      display: inline-block;
      margin-top: 10px;
      padding: 12px 22px;
      border-radius: 8px;
      background: #e4c4ca;
      color: #5a4d50;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <main class="success-card">
    <div class="check" aria-hidden="true">✓</div>
    <p class="brand">NÉRA</p>
    <h1>Mesajınız gönderildi.</h1>
    <p class="message">
      Teşekkürler, <?= $safeName ?>. Mesajınız bize ulaştı.
      En kısa sürede sizinle iletişime geçeceğiz.
    </p>

    <div class="email">
      <strong>E-posta adresiniz:</strong><br>
      <?= $safeEmail ?>
    </div>
<p class="message">
    <strong>Mesajınız:</strong><br>
    <?= nl2br(htmlspecialchars($message, ENT_QUOTES, "UTF-8")) ?>
</p>
    <a href="index.html">Ana sayfaya dön</a>
  </main>
</body>
</html>
