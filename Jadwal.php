<?php
$namaSaya = "Vania"; // ganti dengan namamu untuk highlight

// ================= JADWAL PELAJARAN =================
$hari = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"];

$jadwalPelajaran = [
    "Senin"  => ["POR","POR","POR","BNG","BNG","BJW","BJW","PABP","PABP", "PABP"],
    "Selasa" => ["INF","INF","KKA","KKA","PGD","PGD","PGD","PGD","IPAS","IPAS"],
    "Rabu"   => ["PPS","PPS","BNG","BNG","BIN","BIN","MTK","MTK","SNM","SNM"],
    "Kamis"  => ["PGD","PGD","PGD","PGD","GIM","GIM","GIM","GIM","IPAS","IPAS"],
    "Jumat"  => ["BIN","BIN","SJR","SJR","MTK","MTK","IPAS","IPAS"]
];

// ================= JADWAL PIKET =================
$jadwalPiket = [
    "Senin"  => ["Ahmad,", "Chayu,", "Ulhaq,", "Kynan,", "Zaidan,", "Alif,", "Vania,", "Dova"],
    "Selasa" => ["Anandira,", "Chessa,", "Finza,", "Tegar,", "Rania,", "Vanessa,", "Erel"],
    "Rabu"   => ["Anggita,", "Dimas,", "Furan,", "Maharani,", "Silvi,", "Tiara,", "Athala"],
    "Kamis"  => ["Aurel,", "Darius,", "Galuh,", "Aini,", "Aisyah,", "Zidan,", "Naufal"],
    "Jumat"  => ["Zahran,", "Azzahro,", "Nnyko,", "Destia,", "Keisha,", "Archuleta,", "Khayra"],
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Sekolah</title>
    <style>
        body { font-family: Arial; background: #fff8dc; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 30px; }
        th, td { border: 1px solid black; padding: 6px; text-align: center; }
        th { background: orange; }
        .highlight { background: yellow; font-weight: bold; }
        a { text-decoration: none; background: blue; color: white; padding: 8px 12px; border-radius: 5px; }
    </style>
</head>
<body>

<h2>📚 Jadwal Pelajaran</h2>
<table>
    <tr>
        <th>Hari / Jam</th>
        <?php for($jam=1; $jam<=10; $jam++): ?>
            <th>Jam <?php echo $jam; ?></th>
        <?php endfor; ?>
    </tr>

    <?php foreach($jadwalPelajaran as $namaHari => $mapelList): ?>
    <tr>
        <th><?php echo $namaHari; ?></th>
        <?php foreach($mapelList as $mapel): ?>
            <td><?php echo $mapel; ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>


<h2>🧹 Jadwal Piket Kelas</h2>
<table>
    <tr>
        <th>Hari</th>
        <th>Petugas</th>
    </tr>

    <?php foreach($jadwalPiket as $namaHari => $petugasList): ?>
    <tr>
        <td><?php echo $namaHari; ?></td>
        <td>
            <?php
            foreach($petugasList as $petugas){
                if($petugas == $namaSaya){
                    echo "<span class='highlight'>$petugas</span> ";
                } else {
                    echo "$petugas ";
                }
            }
            ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="biodata.php">← Kembali ke Biodata</a>

</body>
</html>