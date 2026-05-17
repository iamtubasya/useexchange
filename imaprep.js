const { ImapFlow } = require('imapflow');
const fs = require('fs');

const EMAIL = 'ALAMAT_EMAIL';
const APP_PASSWORD = 'PASSWORD_APP';
const SENDER_TARGET = 'do_not_reply@useexchange.com';

const client = new ImapFlow({
    host: 'imap.gmail.com',
    port: 993,
    secure: true,
    logger: false,
    auth: {
        user: EMAIL,
        pass: APP_PASSWORD
    }
});

async function main() {

    await client.connect();

    await client.mailboxOpen('INBOX');

    const messages = await client.search({
        from: SENDER_TARGET
    });

    if (!messages.length) {
        console.log('Email tidak ditemukan');
        return;
    }

    // email terbaru
    const latestId = messages[messages.length - 1];

    const msg = await client.fetchOne(latestId, {
        source: true
    });

    const body = msg.source.toString();

    // ambil isi text/plain
    const match = body.match(
        /Content-Type:\s*text\/plain[\s\S]*?\r\n\r\n([\s\S]*?)\r\n--/i
    );

    if (!match) {
        console.log('Isi pesan tidak ditemukan');
        return;
    }

    let pesan = match[1];

    // decode quoted printable
    pesan = pesan.replace(/=\r?\n/g, '');
    pesan = pesan.replace(/=3D/g, '=');

    pesan = pesan.trim();

    // simpan ke file
    fs.writeFileSync('pesan.txt', pesan);

    console.log('Pesan berhasil disimpan ke pesan.txt');
    console.log(pesan);

    await client.logout();
}

main().catch(console.error);
