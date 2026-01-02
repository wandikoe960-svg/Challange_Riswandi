<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar API</title>
</head>
<body>

<h1>Form Data</h1>

<form action="submit.php" method="POST">
    <label>Nama :</label><br>
    <input type="text" name="nama"><br><br>

    <label>Email :</label><br>
    <input type="text" name="email"><br><br>

    <label>No HP :</label><br>
    <input type="text" name="nohp"><br><br>

    <label>Pesan :</label><br>
    <textarea name="pesan"></textarea><br><br>
    
    <button type="submit">Submit</button>
</form>

<hr>

<h3>API</h3>
<ul>
    <li><a href="/api/halo">API Halo</a></li>
    <li><a href="/api/time">API Time</a></li>
</ul>

</body>
</html>
