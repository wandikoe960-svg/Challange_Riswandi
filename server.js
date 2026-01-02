const express = require('express');
const app = express();
const path = require('path');

app.use(express.urlencoded({ extended: true }));
app.use(express.json());


app.use(express.static(path.join(__dirname, '..', 'myapp')));


app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, '..', 'myapp', 'index.php'));
});

app.post('/submit', (req, res) => {
    const { nama, email, nohp } = req.body;

    if (!nama || nama.trim() === '') {
        return res.send('Nama tidak boleh kosong');
    }

    if (!email.includes('@')) {
        return res.send('Email harus menggunakan @');
    }

    if (!/^[0-9]+$/.test(nohp)) {
        return res.send('Nomor HP harus angka');
    }

    res.send(`
        Data berhasil dikirim <br><br>
        Nama : ${nama} <br>
        Email : ${email} <br>
        No HP : ${nohp}
    `);
});

app.get('/api/info', (req, res) => {
    res.json({
        pesan: "halo ini dari node.js",
        waktu: new Date().toISOString()
    });
});

app.get('/api/time', (req, res) => {
    res.json({
        time: new Date().toLocaleString()
    });
});

app.listen(3000, () => {
    console.log('server jalan di http://localhost:3000');
});
