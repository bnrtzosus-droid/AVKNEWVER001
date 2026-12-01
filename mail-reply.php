<?php
/* Automatic reply sent to the visitor after a message through the site forms (see send.php).
   Six languages: fr, en, de, fi, sv, it.  Plain text + HTML version (multipart/alternative). */
declare(strict_types=1);

const SITE_URL = 'https://furlan-associes.com';
const FIRM = 'Furlan & Associés';
const ADDRESS_1 = 'Piazza Castello, 21';
const ADDRESS_2 = '20121 Milano (MI) Italia';
const PHONE = '04 28 87 01 61';
const PHONE_TEL = '0428870161';
const MAIL = 'contact@furlan-associes.com';

function reply_texts(): array
{
    return [
        'fr' => [
            'subject_q' => 'Furlan & Associés – Nous avons bien reçu votre message',
            'subject_r' => 'Furlan & Associés – Nous avons bien reçu votre demande de rendez-vous',
            'hello' => 'Bonjour %s,',
            'ack_q' => 'Nous avons bien reçu votre message et nous vous en remercions. Un membre de notre équipe en prendra connaissance dans les meilleurs délais et reviendra vers vous.',
            'ack_r' => 'Nous avons bien reçu votre demande de rendez-vous et nous vous en remercions.',
            'slot_label' => 'Créneau souhaité',
            'slot_note' => 'Ce créneau est une demande : notre équipe reviendra vers vous pour vous le confirmer par e-mail ou par téléphone.',
            'conf' => 'Votre message est traité de manière strictement confidentielle.',
            'bye' => 'Cordialement,',
            'tag' => 'Avocats',
            'auto' => 'Ce message a été envoyé automatiquement suite à votre demande sur notre site.',
            'at' => 'à', 'suffix' => '',
            'months' => ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
            'date' => '%d %s %d',
        ],
        'en' => [
            'subject_q' => 'Furlan & Associés – We have received your message',
            'subject_r' => 'Furlan & Associés – We have received your appointment request',
            'hello' => 'Dear %s,',
            'ack_q' => 'We have received your message and thank you for contacting us. A member of our team will review it and get back to you as soon as possible.',
            'ack_r' => 'We have received your appointment request and thank you for contacting us.',
            'slot_label' => 'Requested time',
            'slot_note' => 'This time is a request: our team will contact you to confirm it by email or by phone.',
            'conf' => 'Your message is treated in strict confidence.',
            'bye' => 'Kind regards,',
            'tag' => 'Law firm',
            'auto' => 'This message was sent automatically following your request on our website.',
            'at' => 'at', 'suffix' => '',
            'months' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            'date' => '%d %s %d',
        ],
        'de' => [
            'subject_q' => 'Furlan & Associés – Wir haben Ihre Nachricht erhalten',
            'subject_r' => 'Furlan & Associés – Wir haben Ihre Terminanfrage erhalten',
            'hello' => 'Guten Tag %s,',
            'ack_q' => 'Wir haben Ihre Nachricht erhalten und danken Ihnen für Ihre Kontaktaufnahme. Ein Mitglied unseres Teams wird sich damit befassen und sich schnellstmöglich bei Ihnen melden.',
            'ack_r' => 'Wir haben Ihre Terminanfrage erhalten und danken Ihnen für Ihre Kontaktaufnahme.',
            'slot_label' => 'Gewünschter Termin',
            'slot_note' => 'Dieser Termin ist eine Anfrage: Unser Team meldet sich bei Ihnen, um ihn per E-Mail oder telefonisch zu bestätigen.',
            'conf' => 'Ihre Nachricht wird streng vertraulich behandelt.',
            'bye' => 'Mit freundlichen Grüßen',
            'tag' => 'Rechtsanwälte',
            'auto' => 'Diese Nachricht wurde automatisch aufgrund Ihrer Anfrage auf unserer Website versendet.',
            'at' => 'um', 'suffix' => ' Uhr',
            'months' => ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
            'date' => '%d. %s %d',
        ],
        'fi' => [
            'subject_q' => 'Furlan & Associés – Olemme vastaanottaneet viestisi',
            'subject_r' => 'Furlan & Associés – Olemme vastaanottaneet aikapyyntösi',
            'hello' => 'Hyvä %s,',
            'ack_q' => 'Olemme vastaanottaneet viestisi, kiitos yhteydenotostasi. Tiimimme jäsen perehtyy siihen ja palaa asiaan mahdollisimman pian.',
            'ack_r' => 'Olemme vastaanottaneet aikapyyntösi, kiitos yhteydenotostasi.',
            'slot_label' => 'Toivottu aika',
            'slot_note' => 'Tämä aika on pyyntö: tiimimme ottaa sinuun yhteyttä vahvistaakseen sen sähköpostitse tai puhelimitse.',
            'conf' => 'Viestisi käsitellään ehdottoman luottamuksellisesti.',
            'bye' => 'Ystävällisin terveisin,',
            'tag' => 'Asianajotoimisto',
            'auto' => 'Tämä viesti on lähetetty automaattisesti sivustollamme tekemäsi pyynnön johdosta.',
            'at' => 'klo', 'suffix' => '',
            'months' => ['tammikuuta', 'helmikuuta', 'maaliskuuta', 'huhtikuuta', 'toukokuuta', 'kesäkuuta', 'heinäkuuta', 'elokuuta', 'syyskuuta', 'lokakuuta', 'marraskuuta', 'joulukuuta'],
            'date' => '%d. %s %d',
        ],
        'sv' => [
            'subject_q' => 'Furlan & Associés – Vi har tagit emot ditt meddelande',
            'subject_r' => 'Furlan & Associés – Vi har tagit emot din tidsbokning',
            'hello' => 'Hej %s,',
            'ack_q' => 'Vi har tagit emot ditt meddelande och tackar för att du kontaktade oss. En medlem i vårt team tar del av det och återkommer till dig så snart som möjligt.',
            'ack_r' => 'Vi har tagit emot din tidsbokning och tackar för att du kontaktade oss.',
            'slot_label' => 'Önskad tid',
            'slot_note' => 'Tiden är en förfrågan: vårt team kontaktar dig för att bekräfta den via e-post eller telefon.',
            'conf' => 'Ditt meddelande behandlas strikt konfidentiellt.',
            'bye' => 'Vänliga hälsningar,',
            'tag' => 'Advokatbyrå',
            'auto' => 'Detta meddelande har skickats automatiskt efter din förfrågan på vår webbplats.',
            'at' => 'kl.', 'suffix' => '',
            'months' => ['januari', 'februari', 'mars', 'april', 'maj', 'juni', 'juli', 'augusti', 'september', 'oktober', 'november', 'december'],
            'date' => '%d %s %d',
        ],
        'it' => [
            'subject_q' => 'Furlan & Associés – Abbiamo ricevuto il Suo messaggio',
            'subject_r' => 'Furlan & Associés – Abbiamo ricevuto la Sua richiesta di appuntamento',
            'hello' => 'Gentile %s,',
            'ack_q' => 'Abbiamo ricevuto il Suo messaggio e La ringraziamo per averci contattato. Un membro del nostro team ne prenderà visione e Le risponderà il prima possibile.',
            'ack_r' => 'Abbiamo ricevuto la Sua richiesta di appuntamento e La ringraziamo per averci contattato.',
            'slot_label' => 'Orario richiesto',
            'slot_note' => 'Questo orario è una richiesta: il nostro team La contatterà per confermarlo via e-mail o telefono.',
            'conf' => 'Il Suo messaggio è trattato con la massima riservatezza.',
            'bye' => 'Cordiali saluti,',
            'tag' => 'Studio legale',
            'auto' => 'Questo messaggio è stato inviato automaticamente in seguito alla Sua richiesta sul nostro sito.',
            'at' => 'alle', 'suffix' => '',
            'months' => ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'],
            'date' => '%d %s %d',
        ],
    ];
}

function reply_h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** escaped text in which "e-mail" never breaks over two lines */
function reply_hn(string $s): string
{
    return str_replace(['e-mail', 'E-Mail'], ['<span style="white-space:nowrap">e-mail</span>', '<span style="white-space:nowrap">E-Mail</span>'], reply_h($s));
}

/** @return array{subject:string,text:string,html:string} */
function build_reply(string $lang, string $form, string $prenom, string $nom, string $date, string $heure): array
{
    $all = reply_texts();
    $lang = isset($all[$lang]) ? $lang : 'fr';
    $t = $all[$lang];
    $name = trim($prenom . ' ' . $nom);
    $isRdv = $form === 'rdv';

    $slot = '';
    if ($date !== '' && $heure !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        $when = $d ? sprintf($t['date'], (int)$d->format('j'), $t['months'][(int)$d->format('n') - 1], (int)$d->format('Y')) : $date;
        $slot = $when . ' ' . $t['at'] . ' ' . $heure . $t['suffix'];
    }

    $subject = $isRdv ? $t['subject_r'] : $t['subject_q'];
    $hello = sprintf($t['hello'], $name);
    $ack = $isRdv ? $t['ack_r'] : $t['ack_q'];
    $home = SITE_URL . ($lang === 'fr' ? '/' : '/' . $lang . '/');
    $maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(ADDRESS_1 . ', ' . ADDRESS_2);

    // ---------------------------------------------------------------- plain text
    $text = [$hello, '', $ack];
    if ($slot !== '') {
        $text[] = '';
        $text[] = mb_strtoupper($t['slot_label']) . ' : ' . $slot;
        $text[] = $t['slot_note'];
    }
    $text[] = '';
    $text[] = $t['conf'];
    $text[] = '';
    $text[] = $t['bye'];
    $text[] = FIRM;
    $text[] = '';
    $text[] = '--';
    $text[] = FIRM . ' · ' . $t['tag'];
    $text[] = ADDRESS_1 . ', ' . ADDRESS_2;
    $text[] = PHONE . ' · ' . MAIL . ' · ' . $home;
    $text[] = '';
    $text[] = $t['auto'];

    // ---------------------------------------------------------------- HTML
    $serif = "Georgia,'Times New Roman',Times,serif";
    $sans = "'Helvetica Neue',Helvetica,Arial,sans-serif";
    $teal = '#428c9e';
    $deep = '#1f4f5b';

    $slotBlock = '';
    if ($slot !== '') {
        $slotBlock = '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:6px 0 26px"><tr>'
            . '<td width="3" style="background:' . $teal . ';font-size:0;line-height:0">&nbsp;</td>'
            . '<td style="padding:4px 0 4px 18px">'
            . '<div style="font-family:' . $sans . ';font-size:11px;letter-spacing:2px;text-transform:uppercase;color:' . $teal . ';font-weight:bold;margin:0 0 6px">' . reply_h($t['slot_label']) . '</div>'
            . '<div style="font-family:' . $serif . ';font-size:21px;line-height:1.35;color:' . $deep . ';margin:0 0 8px">' . reply_h($slot) . '</div>'
            . '<div style="font-family:' . $sans . ';font-size:13px;line-height:1.65;color:#6b7a80">' . reply_hn($t['slot_note']) . '</div>'
            . '</td></tr></table>';
    }

    $html = '<!DOCTYPE html><html lang="' . $lang . '" xmlns="http://www.w3.org/1999/xhtml"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1"><meta name="x-apple-disable-message-reformatting">'
        . '<meta name="color-scheme" content="light only"><meta name="supported-color-schemes" content="light only">'
        . '<title>' . reply_h($subject) . '</title>'
        . '<style>a[x-apple-data-detectors]{color:inherit!important;text-decoration:none!important;font-size:inherit!important;font-family:inherit!important;font-weight:inherit!important;line-height:inherit!important}'
        . 'u+#body a{color:inherit;text-decoration:none}'
        . '@media only screen and (max-width:520px){.px{padding-left:22px!important;padding-right:22px!important}.hello{font-size:20px!important}}</style></head>'
        . '<body id="body" style="margin:0;padding:0;background:#ffffff;-webkit-text-size-adjust:100%">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#ffffff"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%">'
        // top line + masthead
        . '<tr><td style="height:5px;line-height:5px;font-size:0;background:' . $teal . '">&nbsp;</td></tr>'
        . '<tr><td class="px" style="padding:34px 36px 26px"><table role="presentation" cellpadding="0" cellspacing="0"><tr>'
        . '<td style="padding-right:16px;vertical-align:middle"><img src="' . SITE_URL . '/assets/img/logo-512.png" width="58" height="58" alt="' . reply_h(FIRM) . '" style="display:block;border:0;border-radius:29px"></td>'
        . '<td style="vertical-align:middle"><div style="font-family:' . $serif . ';font-size:19px;letter-spacing:3px;text-transform:uppercase;color:' . $deep . '">' . reply_h(FIRM) . '</div>'
        . '<div style="font-family:' . $sans . ';font-size:10px;letter-spacing:3px;text-transform:uppercase;color:#8a9ba0;margin-top:5px">' . reply_h($t['tag']) . ' · Milano</div></td>'
        . '</tr></table></td></tr>'
        . '<tr><td class="px" style="padding:0 36px"><div style="height:1px;line-height:1px;font-size:0;background:#dfe7ea">&nbsp;</div></td></tr>'
        // body
        . '<tr><td class="px" style="padding:34px 36px 12px;font-family:' . $sans . ';color:#3d4a4f">'
        . '<p class="hello" style="margin:0 0 20px;font-family:' . $serif . ';font-size:22px;line-height:1.35;color:' . $deep . '">' . reply_h($hello) . '</p>'
        . '<p style="margin:0 0 22px;font-size:15px;line-height:1.8">' . reply_hn($ack) . '</p>'
        . $slotBlock
        . '<p style="margin:0 0 30px;font-size:13px;line-height:1.7;color:#7d8b90">' . reply_h($t['conf']) . '</p>'
        . '<p style="margin:0 0 4px;font-size:15px;line-height:1.6">' . reply_h($t['bye']) . '</p>'
        . '<p style="margin:0 0 20px;font-family:' . $serif . ';font-size:18px;font-style:italic;color:' . $deep . '">' . reply_h(FIRM) . '</p>'
        . '</td></tr>'
        // footer
        . '<tr><td class="px" style="padding:26px 36px 34px;background:#f4f7f8;border-top:1px solid #e3ebee;font-family:' . $sans . ';font-size:12px;line-height:1.9;color:#7d8b90">'
        . '<div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:' . $deep . ';font-weight:bold;margin-bottom:6px">' . reply_h(FIRM) . '</div>'
        . '<a href="' . $maps . '" style="color:#7d8b90;text-decoration:none">' . reply_h(ADDRESS_1) . '<br>' . reply_h(ADDRESS_2) . '</a><br>'
        . '<a href="tel:' . PHONE_TEL . '" style="color:#7d8b90;text-decoration:none">' . reply_h(PHONE) . '</a>'
        . ' &nbsp;·&nbsp; <a href="mailto:' . MAIL . '" style="color:' . $teal . ';text-decoration:none">' . MAIL . '</a><br>'
        . '<a href="' . $home . '" style="color:' . $teal . ';text-decoration:none">' . preg_replace('#^https://#', '', SITE_URL) . '</a>'
        . '<div style="margin-top:16px;font-size:11px;line-height:1.6;color:#a2aeb2">' . reply_h($t['auto']) . '</div>'
        . '</td></tr>'
        . '</table></td></tr></table></body></html>';

    return ['subject' => $subject, 'text' => implode("\r\n", $text), 'html' => $html];
}
