<?php
// process.php — handles the "Start an order" form from index.php
// Validates input, blocks obvious bots, sends an email, then redirects
// back to the landing page with a success/error flag.

// --- Configuration -----------------------------------------------------
$to_address   = "hello@quirepress.example"; // change to your real inbox
$site_name    = "Quire Press";
$redirect_url = "index.php";

// --- Only accept POST ---------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: {$redirect_url}");
    exit;
}

// --- Honeypot: real users never fill this hidden field ------------------
if (!empty($_POST['company'])) {
    // Silently pretend success so bots don't learn anything.
    header("Location: {$redirect_url}?sent=1");
    exit;
}

// --- Collect + sanitize input -------------------------------------------
function clean($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$name    = clean($_POST['name'] ?? '');
$email   = clean($_POST['email'] ?? '');
$project = clean($_POST['project'] ?? '');
$message = clean($_POST['message'] ?? '');

// --- Validate -------------------------------------------------------------
$errors = [];

if ($name === '') {
    $errors[] = "Name is required.";
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email is required.";
}
if ($project === '') {
    $errors[] = "Please choose what you're printing.";
}
if ($message === '') {
    $errors[] = "Please add a few details about the project.";
}

if (!empty($errors)) {
    header("Location: {$redirect_url}?sent=0");
    exit;
}

// --- Build + send the email -----------------------------------------------
$subject = "New order inquiry from {$name} — {$site_name}";

$body  = "New inquiry from the Quire landing page:\n\n";
$body .= "Name: {$name}\n";
$body .= "Email: {$email}\n";
$body .= "Project: {$project}\n";
$body .= "Message:\n{$message}\n";

$headers   = [];
$headers[] = "From: {$site_name} <no-reply@quirepress.example>";
$headers[] = "Reply-To: {$name} <{$email}>";
$headers[] = "Content-Type: text/plain; charset=UTF-8";

// mail() requires a configured mail server (sendmail/SMTP) on the host.
// In local/dev environments without one, this will return false — the
// form still degrades gracefully to the ?sent=0 notice.
$sent = @mail($to_address, $subject, $body, implode("\r\n", $headers));

// Optional: also log every inquiry to a local file as a backup record.
$log_line = date('Y-m-d H:i:s') . " | {$name} | {$email} | {$project}\n";
@file_put_contents(__DIR__ . '/inquiries.log', $log_line, FILE_APPEND | LOCK_EX);

header("Location: {$redirect_url}?sent=" . ($sent ? "1" : "0"));
exit;