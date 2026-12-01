<?php
/* Contact forms (rendez-vous + question) -> e-mail to the firm.
   POST fields: prenom, nom, email, message, sujet, date, heure, form, lang, page.
   Answers JSON: {"ok":true} or {"ok":false,"error":"..."}. */
declare(strict_types=1);

const TO   = 'contact@furlan-associes.com';
const FROM = 'contact@furlan-associes.com';   // must be a mailbox of the domain, or the host may refuse the message

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function out(int $code, array $data): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function clean(string $s, int $max, bool $multiline = false): string
{
    $s = preg_replace($multiline ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u' : '/[\x00-\x1F\x7F]/u', '', $s) ?? '';
    return mb_substr(trim($s), 0, $max);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    out(405, ['ok' => false, 'error' => 'method']);
}

$prenom  = clean((string)($_POST['prenom'] ?? ''), 80);
$nom     = clean((string)($_POST['nom'] ?? ''), 80);
$email   = clean((string)($_POST['email'] ?? ''), 160);
$message = clean((string)($_POST['message'] ?? ''), 5000, true);
$sujet   = clean((string)($_POST['sujet'] ?? ''), 120);
$date    = clean((string)($_POST['date'] ?? ''), 10);
$heure   = clean((string)($_POST['heure'] ?? ''), 5);
$form    = ((string)($_POST['form'] ?? '') === 'rdv') ? 'rdv' : 'question';
$lang    = in_array((string)($_POST['lang'] ?? ''), ['fr', 'en', 'de', 'fi', 'sv', 'it'], true) ? (string)$_POST['lang'] : 'fr';
$page    = clean((string)($_POST['page'] ?? ''), 120);

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) { $date = ''; }
if (!preg_match('/^\d{2}:\d{2}$/', $heure)) { $heure = ''; }

$hasSlot = ($date !== '' && $heure !== '');
if ($prenom === '' || $nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($message === '' && !$hasSlot)) {
    out(422, ['ok' => false, 'error' => 'invalid']);
}

$title = $form === 'rdv' ? 'Demande de rendez-vous' : 'Question';
$lines = [
    $title . ' reçue via le site (langue du visiteur : ' . strtoupper($lang) . ')',
    '',
    'Prénom : ' . $prenom,
    'Nom : ' . $nom,
    'E-mail : ' . $email,
];
if ($sujet !== '') { $lines[] = 'Sujet : ' . $sujet; }
if ($hasSlot) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    $lines[] = 'Rendez-vous souhaité : ' . ($d ? $d->format('d/m/Y') : $date) . ' à ' . $heure;
}
$lines[] = '';
$lines[] = 'Message :';
$lines[] = $message !== '' ? $message : '(aucun message)';
$lines[] = '';
$lines[] = '--';
$lines[] = 'Page : ' . $page;
$body = implode("\r\n", $lines);

$subject = '=?UTF-8?B?' . base64_encode('[Site] ' . $title . ' – ' . $prenom . ' ' . $nom) . '?=';
$headers = [
    'From' => '=?UTF-8?B?' . base64_encode('Site Furlan & Associés') . '?= <' . FROM . '>',
    'Reply-To' => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding' => '8bit',
];

// test hook (never set on the real server): write the message to a file instead of sending it
$debug = getenv('FA_MAIL_FILE');
if (is_string($debug) && $debug !== '') {
    $sent = file_put_contents($debug, "To: " . TO . "\nSubject: " . $subject . "\n" . http_build_query($headers, '', "\n") . "\n\n" . $body . "\n---\n", FILE_APPEND) !== false;
} else {
    $sent = mail(TO, $subject, $body, $headers);
}

if (!$sent) {
    out(500, ['ok' => false, 'error' => 'send']);
}

// automatic acknowledgement to the visitor, in the language of the page (a failure here never fails the request)
require __DIR__ . '/mail-reply.php';
try {
    $r = build_reply($lang, $form, $prenom, $nom, $sujet, $date, $heure, $message);
    $boundary = 'fa_' . bin2hex(random_bytes(12));
    $replyBody = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($r['text']))
        . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($r['html']))
        . "--$boundary--";
    $replySubject = '=?UTF-8?B?' . base64_encode($r['subject']) . '?=';
    $replyHeaders = [
        'From' => '=?UTF-8?B?' . base64_encode('Furlan & Associés') . '?= <' . FROM . '>',
        'Reply-To' => TO,
        'MIME-Version' => '1.0',
        'Content-Type' => 'multipart/alternative; boundary="' . $boundary . '"',
        'Auto-Submitted' => 'auto-replied',
        'X-Auto-Response-Suppress' => 'All',
    ];
    if (is_string($debug) && $debug !== '') {
        file_put_contents($debug, "AUTOREPLY To: " . $email . "\nSubject: " . $r['subject'] . "\nLang: " . $lang . "\n\n" . $r['text'] . "\n\n[HTML]\n" . $r['html'] . "\n---\n", FILE_APPEND);
    } else {
        @mail($email, $replySubject, $replyBody, $replyHeaders);
    }
} catch (Throwable $e) {
    // the message to the firm has already been sent
}
out(200, ['ok' => true]);
