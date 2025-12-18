<?php
header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: no-referrer");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

session_start();

/* === RATE LIMIT === */
if (!isset($_SESSION['last_send'])) {
    $_SESSION['last_send'] = 0;
}
if (time() - $_SESSION['last_send'] < 30) {
    echo json_encode(["status"=>"error","msg"=>"Odczekaj chwilę przed kolejną wiadomością."]);
    exit;
}
$_SESSION['last_send'] = time();

/* === HONEYPOT === */
if (!empty($_POST['company'] ?? '')) {
    echo json_encode(["status"=>"error","msg"=>"Spam detected."]);
    exit;
}

/* === DANE === */
$name    = trim($_POST["name"] ?? "");
$email   = trim($_POST["email"] ?? "");
$type    = trim($_POST["type"] ?? "");
$message = trim($_POST["message"] ?? "");

/* === WALIDACJA === */
if ($name === "" || $email === "" || $message === "") {
    echo json_encode(["status"=>"error","msg"=>"Brak wymaganych pól."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status"=>"error","msg"=>"Nieprawidłowy email."]);
    exit;
}

if (mb_strlen($name) > 100 || mb_strlen($message) > 2000) {
    echo json_encode(["status"=>"error","msg"=>"Za długie dane."]);
    exit;
}

/* === OCHRONA HEADER INJECTION === */
$email = str_replace(["\r", "\n"], "", $email);

/* === ESCAPING === */
function clean($v) {
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$name    = clean($name);
$type    = clean($type);
$message = clean($message);

/* === EMAIL === */
$recipients = [
    "Marlena.krzysik@gmail.com",
    "marlenmarczak@gmail.com",
    "akademia.mlodziezy.nowoczesnej@gmail.com"
];
$to = implode(",", $recipients);

$subject = "Nowa wiadomość ze strony GoForJoy – $type";

$body = "
Imię: $name
E-mail: $email
Typ zgłoszenia: $type

Wiadomość:
$message
";

$headers  = "From: GoForJoy <no-reply@goforjoy.com.pl>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";

$success = mail($to, $subject, $body, $headers);

echo json_encode([
    "status" => $success ? "ok" : "error",
    "msg"    => $success ? "Mail wysłany!" : "Błąd wysyłania."
]);
