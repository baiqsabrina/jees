<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Form</title>
<link rel="stylesheet" href="ble.css">
</head>
<body>

<div class="card">
    <h2>Student Form</h2>

    <form method="POST" id="jin" action="proses.php">
        <input type="text" name="namaInput" placeholder="Masukkan nama" required><br>
        <input type="text" name="NIM" placeholder="Masukkan NIM" required><br>

        <div class="button-group">
            <button type="submit" class="btn-simpan">Simpan</button>
        </div>
    </form>
</div>
<script src = "bub.js" ></script>
</body>
</html>