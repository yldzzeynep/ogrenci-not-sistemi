<!DOCTYPE html>
<html>
<head>
    <title>Öğrenci Not Sistemi</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        form { margin-bottom: 30px; }
    </style>
</head>
<body>

    <h2>Öğrenci Not Girişi</h2>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        Öğrenci Adı: <input type="text" name="ogrenci_adi" required><br><br>
        Ders Seçiniz: 
        <select name="ders_adi">
            <option value="Matematik">Matematik</option>
            <option value="Fizik">Fizik</option>
            <option value="Programlama">Programlama</option>
        </select><br><br>
        Vize (%40): <input type="number" name="vize" required><br><br>
        Final (%60): <input type="number" name="final" required><br><br>
        <button type="submit">Hesapla ve Kaydet</button>
    </form>

    <hr>

    <h2>Kayıtlı Notlar</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Öğrenci Adı</th>
            <th>Ders</th>
            <th>Vize</th>
            <th>Final</th>
            <th>Geçme Notu</th>
        </tr>
        <?php foreach($ogrenciler as $row): ?>
        <tr>
            <td><?php echo $row->id; ?></td>
            <td><?php echo $row->ogrenci_adi; ?></td>
            <td><?php echo $row->ders_adi; ?></td>
            <td><?php echo $row->vize; ?></td>
            <td><?php echo $row->final; ?></td>
            <td><strong><?php echo $row->gecme_notu; ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>