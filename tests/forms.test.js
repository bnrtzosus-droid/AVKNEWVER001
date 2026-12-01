/* Contact forms test - run with:  node tests/forms.test.js
   Needs PHP (php -S). The message is written to a file instead of being e-mailed (FA_MAIL_FILE test hook in send.php). */
const { chromium } = require('playwright');
const { spawn } = require('child_process');
const os = require('os');
const path = require('path');
const fs = require('fs');

const ROOT = path.resolve(__dirname, '..');
const PORT = 8310;
const BASE = 'http://127.0.0.1:' + PORT;
const MAILFILE = path.join(os.tmpdir(), 'fa_test_mail.txt');
const forget = () => { for (const f of [MAILFILE]) { try { fs.unlinkSync(f); } catch (e) {} } };

let passed = 0, failed = 0;
function ok(c, n, x) { if (c) { passed++; console.log('  ok   ' + n); } else { failed++; console.log('  FAIL ' + n + (x ? '  -> ' + x : '')); } }
const mail = () => { try { return fs.readFileSync(MAILFILE, 'utf8'); } catch (e) { return ''; } };
const post = (fields, headers) => fetch(BASE + '/send.php', { method: 'POST', headers: Object.assign({ 'Content-Type': 'application/x-www-form-urlencoded' }, headers || {}), body: new URLSearchParams(fields) }).then(async (r) => ({ status: r.status, body: await r.json() }));

(async () => {
  forget();
  const srv = spawn('php', ['-S', '127.0.0.1:' + PORT, '-t', ROOT], { stdio: 'ignore', env: Object.assign({}, process.env, { FA_MAIL_FILE: MAILFILE }) });
  await new Promise((r) => setTimeout(r, 1200));
  const browser = await chromium.launch();
  try {
    console.log('\n1. send.php (server side)');
    const good = { prenom: 'Marie', nom: 'Rossi', email: 'marie@example.com', message: 'Bonjour,\nje voudrais un rendez-vous.', form: 'question', lang: 'it', page: '/it/cabinet' };
    let r = await post(good);
    ok(r.status === 200 && r.body.ok === true, 'valid message accepted');
    const m = mail();
    ok(/To: contact@furlan-associes\.com/.test(m) && /Marie/.test(m) && /marie@example\.com/.test(m) && /je voudrais un rendez-vous/.test(m), 'e-mail addressed to contact@furlan-associes.com with the content');
    ok(/Reply-To=marie%40example\.com/.test(m), 'Reply-To is the visitor');
    r = await post(Object.assign({}, good, { email: 'pas-un-email' }));
    ok(r.status === 422 && r.body.ok === false, 'invalid e-mail refused');
    r = await post(Object.assign({}, good, { nom: '' }));
    ok(r.status === 422, 'missing name refused');
    r = await post(Object.assign({}, good, { message: '' }));
    ok(r.status === 422, 'no message and no appointment slot refused');
    r = await post(Object.assign({}, good, { message: '', form: 'rdv', date: '2026-12-15', heure: '10:00' }));
    ok(r.status === 200 && /15\/12\/2026 à 10:00/.test(mail()), 'appointment slot alone is enough, date shown as 15/12/2026 à 10:00');
    const inj = await post(Object.assign({}, good, { nom: 'Rossi\r\nBcc: x@evil.example', email: 'a@b.com' }));
    ok(!/\nBcc:/.test(mail()), 'header injection neutralised');
    const g = await fetch(BASE + '/send.php');
    ok(g.status === 405, 'GET refused');
    forget();


    console.log('\n1b. Automatic reply to the visitor (6 languages)');
    const EXPECT = {
      fr: [/Subject: Furlan & Associés – Nous avons bien reçu votre demande de rendez-vous/, /Bonjour Marie Rossi,/, /15 décembre 2026 à 10:00/],
      en: [/Subject: Furlan & Associés – We have received your appointment request/, /Dear Marie Rossi,/, /15 December 2026 at 10:00/],
      de: [/Subject: Furlan & Associés – Wir haben Ihre Terminanfrage erhalten/, /Guten Tag Marie Rossi,/, /15\. Dezember 2026 um 10:00 Uhr/],
      fi: [/Subject: Furlan & Associés – Olemme vastaanottaneet aikapyyntösi/, /Hyvä Marie Rossi,/, /15\. joulukuuta 2026 klo 10:00/],
      sv: [/Subject: Furlan & Associés – Vi har tagit emot din tidsbokning/, /Hej Marie Rossi,/, /15 december 2026 kl\. 10:00/],
      it: [/Subject: Furlan & Associés – Abbiamo ricevuto la Sua richiesta di appuntamento/, /Gentile Marie Rossi,/, /15 dicembre 2026 alle 10:00/],
    };
    for (const l of ['fr', 'en', 'de', 'fi', 'sv', 'it']) {
      forget();
      await post({ prenom: 'Marie', nom: 'Rossi', email: 'marie@example.com', message: 'Test <b>gras</b>', form: 'rdv', date: '2026-12-15', heure: '10:00', lang: l, page: '/' });
      const mm = mail();
      const reply = mm.slice(mm.indexOf('AUTOREPLY'));
      ok(/AUTOREPLY To: marie@example\.com/.test(reply) && EXPECT[l].every((re) => re.test(reply)), l + ': reply to the visitor in the right language, with the requested day and time');
      ok(!/Test <b>gras/.test(reply) && !/(Summary|Récapitulatif|Zusammenfassung|Yhteenveto|Sammanfattning|Riepilogo)/i.test(reply), l + ': no recap of the visitor message in the reply');
    }
    forget();
    await post({ prenom: 'Marie', nom: 'Rossi', email: 'marie@example.com', message: 'Hallo', form: 'question', sujet: 'Erbrecht', lang: 'de', page: '/de/cabinet' });
    ok(/Subject: Furlan & Associés – Wir haben Ihre Nachricht erhalten/.test(mail()) && !/Gewünschter Termin/.test(mail().slice(mail().indexOf('AUTOREPLY'), mail().indexOf('[HTML]'))), 'question form: no appointment line');
    forget();
    await post({ prenom: 'Marie<b>x</b>', nom: 'Rossi', email: 'marie@example.com', message: 'x', form: 'question', lang: 'en', page: '/' });
    ok(/&lt;b&gt;x&lt;\/b&gt;/.test(mail()) && !/Marie<b>x<\/b> Rossi,\s*<\/p>/.test(mail().slice(mail().indexOf('[HTML]'))), 'a name typed with HTML is escaped in the HTML version');
    forget();
    await post({ prenom: 'Marie', nom: 'Rossi', email: 'marie@example.com', message: 'x', form: 'question', lang: 'xx', page: '/' });
    ok(/Bonjour Marie Rossi,/.test(mail()), 'unknown language falls back to French');
    forget();

    console.log('\n2. In the browser (rendez-vous, Italian)');
    const c = await browser.newContext({ viewport: { width: 1100, height: 900 }, locale: 'it-IT' });
    const p = await c.newPage();
    await p.goto(BASE + '/it/rendez-vous.html');
    await p.locator('form[data-contact] button[type=submit]').click();
    ok(/Inserisci nome, cognome/.test(await p.locator('.form-msg').innerText()), 'empty form: message in Italian, nothing sent');
    await p.fill('input[name=prenom]', 'Luca');
    await p.fill('input[name=nom]', 'Bianchi');
    await p.fill('input[name=email]', 'luca@example.com');
    await p.locator('.cal-g button:not(:disabled)').first().click();
    await p.locator('.cal-s button').first().click();
    await p.fill('textarea[name=message]', 'Vorrei un appuntamento.');
    await p.locator('form[data-contact] button[type=submit]').click();
    await p.waitForFunction(() => /Grazie/.test(document.querySelector('.form-msg').textContent));
    ok(true, 'success message in Italian: ' + (await p.locator('.form-msg').innerText()));
    ok((await p.inputValue('input[name=prenom]')) === '' && (await p.inputValue('textarea[name=message]')) === '', 'form emptied after sending');
    ok(/Prénom : Luca/.test(mail()) && /Nom : Bianchi/.test(mail()) && /Rendez-vous souhaité : \d\d\/\d\d\/\d{4} à \d\d:\d\d/.test(mail()) && /langue du visiteur : IT/.test(mail()), 'e-mail has the name, the chosen day/time and the language', JSON.stringify(mail().slice(-600)));
    ok((await p.locator('.cal-t p').count()) === 1, 'calendar selection reset after sending');
    await c.close();

    console.log('\n3. In the browser (question form on Cabinet, German, server error)');
    forget();
    const c2 = await browser.newContext({ viewport: { width: 1100, height: 900 }, locale: 'de-DE' });
    const p2 = await c2.newPage();
    await p2.goto(BASE + '/de/cabinet.html');
    await p2.route('**/send.php', (route) => route.fulfill({ status: 500, contentType: 'application/json', body: '{"ok":false}' }));
    await p2.fill('form[data-contact] input[name=prenom]', 'Anna');
    await p2.fill('form[data-contact] input[name=nom]', 'Müller');
    await p2.fill('form[data-contact] input[name=email]', 'anna@example.com');
    await p2.fill('form[data-contact] textarea[name=message]', 'Guten Tag');
    await p2.locator('form[data-contact] button[type=submit]').click();
    await p2.waitForFunction(() => /nicht gesendet/.test(document.querySelector('.form-msg').textContent));
    ok(true, 'server error: message in German, nothing lost');
    ok((await p2.inputValue('form[data-contact] input[name=prenom]')) === 'Anna', 'the typed text is kept after an error');
    await p2.unroute('**/send.php');
    await p2.locator('form[data-contact] button[type=submit]').click();
    await p2.waitForFunction(() => /Vielen Dank/.test(document.querySelector('.form-msg').textContent));
    ok(/Anna/.test(mail()) && /Müller/.test(mail()), 'second try goes through (German confirmation, e-mail received)');
    await c2.close();
  } catch (e) {
    failed++;
    console.log('  FAIL unexpected error: ' + e.message);
  } finally {
    await browser.close();
    srv.kill();
    forget();
  }
  console.log('\n' + passed + ' passed, ' + failed + ' failed');
  process.exit(failed ? 1 : 0);
})();
