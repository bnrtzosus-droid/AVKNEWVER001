<?php
/* Automatic reply sent to the visitor after a message through the site forms (see send.php).
   Six languages: fr, en, de, fi, sv, it.  Plain text + HTML version (multipart/alternative). */
declare(strict_types=1);

const SITE_URL = 'https://furlan-associes.com';
const FIRM = 'Furlan & Associés';
const ADDRESS = 'Piazza Castello, 21 – 20121 Milano (MI) Italia';
const PHONE = '04 28 87 01 61';
const MAIL = 'contact@furlan-associes.com';

function reply_texts(): array
{
    return [
        'fr' => [
            'subject_q' => 'Furlan & Associés – Nous avons bien reçu votre message',
            'subject_r' => 'Furlan & Associés – Nous avons bien reçu votre demande de rendez-vous',
            'hello' => 'Bonjour %s,',
            'intro_q' => 'Nous vous remercions de nous avoir contactés. Votre message a bien été reçu par le cabinet Furlan & Associés.',
            'intro_r' => 'Nous vous remercions de votre demande de rendez-vous, bien reçue par le cabinet Furlan & Associés.',
            'slot' => 'Créneau souhaité : %s à %s. Il s’agit d’une demande : notre équipe vous confirmera le rendez-vous par e-mail ou par téléphone.',
            'next' => 'Un membre de notre équipe étudiera votre demande et vous répondra dans les meilleurs délais.',
            'recap' => 'Récapitulatif de votre demande',
            'l_subject' => 'Sujet', 'l_slot' => 'Créneau souhaité', 'l_message' => 'Votre message',
            'at' => 'à',
            'reply' => 'Vous pouvez répondre directement à cet e-mail pour compléter votre demande.',
            'conf' => 'Les informations que vous nous communiquez sont traitées de manière confidentielle et ne sont utilisées que pour répondre à votre demande.',
            'bye' => 'Cordialement,',
            'team' => 'Le cabinet Furlan & Associés',
            'auto' => 'Cet e-mail a été envoyé automatiquement suite à votre demande sur notre site.',
            'months' => ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
            'date' => '%d %s %d',
        ],
        'en' => [
            'subject_q' => 'Furlan & Associés – We have received your message',
            'subject_r' => 'Furlan & Associés – We have received your appointment request',
            'hello' => 'Dear %s,',
            'intro_q' => 'Thank you for contacting us. Your message has been received by the law firm Furlan & Associés.',
            'intro_r' => 'Thank you for your appointment request, which has been received by the law firm Furlan & Associés.',
            'slot' => 'Requested time: %s at %s. This is a request only: our team will confirm the appointment to you by email or by phone.',
            'next' => 'A member of our team will review your request and reply to you as soon as possible.',
            'recap' => 'Summary of your request',
            'l_subject' => 'Subject', 'l_slot' => 'Requested time', 'l_message' => 'Your message',
            'at' => 'at',
            'reply' => 'You can reply directly to this email to add to your request.',
            'conf' => 'The information you send us is treated confidentially and is used only to answer your request.',
            'bye' => 'Kind regards,',
            'team' => 'The Furlan & Associés law firm',
            'auto' => 'This email was sent automatically following your request on our website.',
            'months' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            'date' => '%d %s %d',
        ],
        'de' => [
            'subject_q' => 'Furlan & Associés – Wir haben Ihre Nachricht erhalten',
            'subject_r' => 'Furlan & Associés – Wir haben Ihre Terminanfrage erhalten',
            'hello' => 'Guten Tag %s,',
            'intro_q' => 'vielen Dank für Ihre Kontaktaufnahme. Ihre Nachricht ist bei der Kanzlei Furlan & Associés eingegangen.',
            'intro_r' => 'vielen Dank für Ihre Terminanfrage, die bei der Kanzlei Furlan & Associés eingegangen ist.',
            'slot' => 'Gewünschter Termin: %s um %s Uhr. Dies ist eine Anfrage: Unser Team bestätigt Ihnen den Termin per E-Mail oder telefonisch.',
            'next' => 'Ein Mitglied unseres Teams prüft Ihr Anliegen und antwortet Ihnen schnellstmöglich.',
            'recap' => 'Zusammenfassung Ihrer Anfrage',
            'l_subject' => 'Betreff', 'l_slot' => 'Gewünschter Termin', 'l_message' => 'Ihre Nachricht',
            'at' => 'um',
            'reply' => 'Sie können direkt auf diese E-Mail antworten, um Ihre Anfrage zu ergänzen.',
            'conf' => 'Die Angaben, die Sie uns mitteilen, werden vertraulich behandelt und nur zur Beantwortung Ihrer Anfrage verwendet.',
            'bye' => 'Mit freundlichen Grüßen',
            'team' => 'Ihre Kanzlei Furlan & Associés',
            'auto' => 'Diese E-Mail wurde automatisch aufgrund Ihrer Anfrage auf unserer Website versendet.',
            'months' => ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
            'date' => '%d. %s %d',
        ],
        'fi' => [
            'subject_q' => 'Furlan & Associés – Olemme vastaanottaneet viestisi',
            'subject_r' => 'Furlan & Associés – Olemme vastaanottaneet aikapyyntösi',
            'hello' => 'Hyvä %s,',
            'intro_q' => 'kiitos yhteydenotostasi. Viestisi on vastaanotettu asianajotoimisto Furlan & Associésissa.',
            'intro_r' => 'kiitos aikapyynnöstäsi. Pyyntö on vastaanotettu asianajotoimisto Furlan & Associésissa.',
            'slot' => 'Toivottu aika: %s klo %s. Kyseessä on pyyntö: tiimimme vahvistaa ajan sinulle sähköpostitse tai puhelimitse.',
            'next' => 'Tiimimme jäsen perehtyy pyyntöösi ja vastaa sinulle mahdollisimman pian.',
            'recap' => 'Yhteenveto pyynnöstäsi',
            'l_subject' => 'Aihe', 'l_slot' => 'Toivottu aika', 'l_message' => 'Viestisi',
            'at' => 'klo',
            'reply' => 'Voit vastata suoraan tähän sähköpostiin täydentääksesi pyyntöäsi.',
            'conf' => 'Meille antamasi tiedot käsitellään luottamuksellisesti, ja niitä käytetään vain pyyntösi hoitamiseen.',
            'bye' => 'Ystävällisin terveisin,',
            'team' => 'Asianajotoimisto Furlan & Associés',
            'auto' => 'Tämä sähköposti on lähetetty automaattisesti sivustollamme tekemäsi pyynnön johdosta.',
            'months' => ['tammikuuta', 'helmikuuta', 'maaliskuuta', 'huhtikuuta', 'toukokuuta', 'kesäkuuta', 'heinäkuuta', 'elokuuta', 'syyskuuta', 'lokakuuta', 'marraskuuta', 'joulukuuta'],
            'date' => '%d. %s %d',
        ],
        'sv' => [
            'subject_q' => 'Furlan & Associés – Vi har tagit emot ditt meddelande',
            'subject_r' => 'Furlan & Associés – Vi har tagit emot din tidsbokning',
            'hello' => 'Hej %s,',
            'intro_q' => 'tack för att du kontaktade oss. Ditt meddelande har tagits emot av advokatbyrån Furlan & Associés.',
            'intro_r' => 'tack för din tidsbokning, som har tagits emot av advokatbyrån Furlan & Associés.',
            'slot' => 'Önskad tid: %s kl. %s. Detta är en förfrågan: vårt team bekräftar tiden för dig via e-post eller telefon.',
            'next' => 'En medlem i vårt team går igenom din förfrågan och svarar dig så snart som möjligt.',
            'recap' => 'Sammanfattning av din förfrågan',
            'l_subject' => 'Ämne', 'l_slot' => 'Önskad tid', 'l_message' => 'Ditt meddelande',
            'at' => 'kl.',
            'reply' => 'Du kan svara direkt på detta e-postmeddelande för att komplettera din förfrågan.',
            'conf' => 'De uppgifter du lämnar till oss behandlas konfidentiellt och används endast för att besvara din förfrågan.',
            'bye' => 'Vänliga hälsningar,',
            'team' => 'Advokatbyrån Furlan & Associés',
            'auto' => 'Detta e-postmeddelande har skickats automatiskt efter din förfrågan på vår webbplats.',
            'months' => ['januari', 'februari', 'mars', 'april', 'maj', 'juni', 'juli', 'augusti', 'september', 'oktober', 'november', 'december'],
            'date' => '%d %s %d',
        ],
        'it' => [
            'subject_q' => 'Furlan & Associés – Abbiamo ricevuto il Suo messaggio',
            'subject_r' => 'Furlan & Associés – Abbiamo ricevuto la Sua richiesta di appuntamento',
            'hello' => 'Gentile %s,',
            'intro_q' => 'La ringraziamo per averci contattato. Il Suo messaggio è stato ricevuto dallo studio legale Furlan & Associés.',
            'intro_r' => 'La ringraziamo per la Sua richiesta di appuntamento, ricevuta dallo studio legale Furlan & Associés.',
            'slot' => 'Orario richiesto: %s alle %s. Si tratta di una richiesta: il nostro team Le confermerà l’appuntamento via e-mail o telefono.',
            'next' => 'Un membro del nostro team esaminerà la Sua richiesta e Le risponderà il prima possibile.',
            'recap' => 'Riepilogo della Sua richiesta',
            'l_subject' => 'Oggetto', 'l_slot' => 'Orario richiesto', 'l_message' => 'Il Suo messaggio',
            'at' => 'alle',
            'reply' => 'Può rispondere direttamente a questa e-mail per integrare la Sua richiesta.',
            'conf' => 'Le informazioni che ci comunica sono trattate in modo riservato e utilizzate solo per rispondere alla Sua richiesta.',
            'bye' => 'Cordiali saluti,',
            'team' => 'Lo studio legale Furlan & Associés',
            'auto' => 'Questa e-mail è stata inviata automaticamente in seguito alla Sua richiesta sul nostro sito.',
            'months' => ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'],
            'date' => '%d %s %d',
        ],
    ];
}

function reply_h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** @return array{subject:string,text:string,html:string} */
function build_reply(string $lang, string $form, string $prenom, string $nom, string $sujet, string $date, string $heure, string $message): array
{
    $all = reply_texts();
    $t = $all[$lang] ?? $all['fr'];
    $lang = isset($all[$lang]) ? $lang : 'fr';
    $name = trim($prenom . ' ' . $nom);
    $c = $lang === 'fr' ? ' : ' : ': ';   // French typography puts a space before the colon

    $slot = '';
    $when = '';
    if ($date !== '' && $heure !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        $when = $d ? sprintf($t['date'], (int)$d->format('j'), $t['months'][(int)$d->format('n') - 1], (int)$d->format('Y')) : $date;
        $slot = $when . ' ' . $t['at'] . ' ' . $heure;
    }

    $intro = $form === 'rdv' ? $t['intro_r'] : $t['intro_q'];
    $subject = $form === 'rdv' ? $t['subject_r'] : $t['subject_q'];
    $hello = sprintf($t['hello'], $name);
    // German / Finnish / Swedish / Italian intros continue the greeting line: start with a capital where the language needs it
    $intro = ($lang === 'de' || $lang === 'fi' || $lang === 'sv') ? mb_strtoupper(mb_substr($intro, 0, 1)) . mb_substr($intro, 1) : $intro;

    // ---- plain text
    $text = [$hello, '', $intro];
    if ($slot !== '') {
        $text[] = '';
        $text[] = sprintf($t['slot'], $when, $heure);
    }
    $text[] = '';
    $text[] = $t['next'];
    $text[] = '';
    $text[] = '— ' . $t['recap'] . ' —';
    if ($sujet !== '') { $text[] = $t['l_subject'] . $c . $sujet; }
    if ($slot !== '') { $text[] = $t['l_slot'] . $c . $slot; }
    if ($message !== '') { $text[] = $t['l_message'] . trim($c) . "\n" . $message; }
    $text[] = '';
    $text[] = $t['reply'];
    $text[] = $t['conf'];
    $text[] = '';
    $text[] = $t['bye'];
    $text[] = $t['team'];
    $text[] = ADDRESS;
    $text[] = PHONE . ' – ' . MAIL . ' – ' . SITE_URL . ($lang === 'fr' ? '/' : '/' . $lang . '/');
    $text[] = '';
    $text[] = $t['auto'];

    // ---- HTML
    $rows = '';
    $row = function (string $label, string $value): string {
        return '<tr><td style="padding:6px 14px 6px 0;color:#8a8a8a;font-size:13px;vertical-align:top;white-space:nowrap">' . reply_h($label) . '</td>'
            . '<td style="padding:6px 0;color:#333;font-size:14px;line-height:1.6">' . $value . '</td></tr>';
    };
    if ($sujet !== '') { $rows .= $row($t['l_subject'], reply_h($sujet)); }
    if ($slot !== '') { $rows .= $row($t['l_slot'], '<strong>' . reply_h($slot) . '</strong>'); }
    if ($message !== '') { $rows .= $row($t['l_message'], nl2br(reply_h($message), false)); }
    $slotNote = $slot !== ''
        ? '<p style="margin:0 0 16px;padding:12px 16px;background:#eef6f8;border-left:3px solid #428c9e;border-radius:4px;color:#2f6c7b;font-size:14px;line-height:1.6">' . reply_h(sprintf($t['slot'], $when, $heure)) . '</p>'
        : '';
    $home = SITE_URL . ($lang === 'fr' ? '/' : '/' . $lang . '/');
    $html = '<!DOCTYPE html><html lang="' . $lang . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . reply_h($subject) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#f3f5f6;font-family:Helvetica,Arial,sans-serif">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f5f6"><tr><td align="center" style="padding:24px 12px">'
        . '<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:8px;overflow:hidden">'
        . '<tr><td style="background:#428c9e;padding:22px 28px"><table role="presentation" cellpadding="0" cellspacing="0"><tr>'
        . '<td style="padding-right:14px"><img src="' . SITE_URL . '/assets/img/logo-512.png" width="52" height="52" alt="" style="display:block;border:0;border-radius:26px"></td>'
        . '<td style="color:#ffffff;font-size:20px;font-weight:bold;letter-spacing:.3px">' . reply_h(FIRM) . '</td></tr></table></td></tr>'
        . '<tr><td style="padding:30px 28px 8px;color:#444;font-size:15px;line-height:1.7">'
        . '<p style="margin:0 0 16px;font-size:17px;color:#2f6c7b;font-weight:bold">' . reply_h($hello) . '</p>'
        . '<p style="margin:0 0 16px">' . reply_h($intro) . '</p>'
        . $slotNote
        . '<p style="margin:0 0 22px">' . reply_h($t['next']) . '</p>'
        . ($rows !== '' ? '<p style="margin:0 0 8px;color:#428c9e;font-size:13px;font-weight:bold;letter-spacing:1px;text-transform:uppercase">' . reply_h($t['recap']) . '</p>'
            . '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:0 0 22px;border-top:1px solid #e3edf0;border-bottom:1px solid #e3edf0">' . $rows . '</table>' : '')
        . '<p style="margin:0 0 10px;font-size:14px">' . reply_h($t['reply']) . '</p>'
        . '<p style="margin:0 0 24px;font-size:13px;color:#8a8a8a">' . reply_h($t['conf']) . '</p>'
        . '<p style="margin:0 0 2px">' . reply_h($t['bye']) . '</p>'
        . '<p style="margin:0 0 26px;font-weight:bold;color:#2f6c7b">' . reply_h($t['team']) . '</p>'
        . '</td></tr>'
        . '<tr><td style="background:#f7fafb;padding:18px 28px;border-top:1px solid #e3edf0;color:#8a8a8a;font-size:12px;line-height:1.7">'
        . reply_h(FIRM) . ' – ' . reply_h(ADDRESS) . '<br>'
        . reply_h(PHONE) . ' – <a href="mailto:' . MAIL . '" style="color:#428c9e;text-decoration:none">' . MAIL . '</a> – <a href="' . $home . '" style="color:#428c9e;text-decoration:none">' . preg_replace('#^https://#', '', SITE_URL) . '</a><br>'
        . '<span style="color:#aaa">' . reply_h($t['auto']) . '</span>'
        . '</td></tr></table></td></tr></table></body></html>';

    return ['subject' => $subject, 'text' => implode("\r\n", $text), 'html' => $html];
}
