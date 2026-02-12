<?php
// ================== VARIABEL PHP ==================
$nama_lengkap = "Vania Syandana";
$nama_panggilan = "Vania";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tgl_lahir = 02;
$bulan_lahir = 07;
$tahun_lahir = 2010;
$alamat = "JL.Randusari pos 04";
$hobi = ["Makan", "Tidur", "Olahraga"];
$skills = [
  "MEMASAK" => 75,
];
$gender = "Perempuan";
$pendidikan = [
  ["SD", "SD Negeri Bendungan", 2016, 2022],
  ["SMP", "SMP Negeri 10", 2022, 2025],
  ["SMK", "SMK Negeri 08", 2025, 2028]
];
$kewarganegaraan = "Indonesia";
$no_wa = "082141688405";
$email = "vaniasyandana2010 @gmail.com";
$makanan_favorit = ["sup jagung", "Bakso", "Mie Ayam"];
$minuman_favorit = ["Esteh", "Jus Mangga"];
$foto = "foto.jpg"; // simpan foto di folder yang sama
$motto = "Terus belajar";

$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10 = $tahun_sekarang + 10;
$umur_10 = $umur + 10;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Biodata</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f4f4;
}
.container {
  width: 90%;
  margin: auto;
  background: white;
  padding: 20px;
}
img {
  width: 150px;
  border-radius: 10px;
}
.skill {
  background: #ddd;
  border-radius: 10px;
  overflow: hidden;
}
.skill-bar {
  background: #4CAF50;
  color: white;
  padding: 5px;
}
marquee {
  background: black;
  color: white;
  padding: 10px;
  font-weight: bold;
}
table {
  width: 100%;
  border-collapse: collapse;
}
th, td {
  border: 1px solid black;
  padding: 8px;
  text-align: center;
}
</style>
</head>

<body>

<marquee><?= $motto ?></marquee>

<div class="container">
<h2><i class="fa fa-user"></i> Biodata</h2>

<img src="<?= $foto ?>" alt="Foto">

<p><b>Nama:</b> <?= $nama_lengkap ?></p>
<p><b>Nama Panggilan:</b> <?= $nama_panggilan ?></p>
<p><b>Agama:</b> <?= $agama ?></p>
<p><b>TTL:</b> <?= "$tempat_lahir, $tgl_lahir-$bulan_lahir-$tahun_lahir" ?></p>
<p><b>Umur:</b> <?= $umur ?> tahun</p>
<p><b>Alamat:</b> <?= $alamat ?></p>
<p><b>Gender:</b> <?= $gender ?></p>
<p><b>Kewarganegaraan:</b> <?= $kewarganegaraan ?></p>
<p><b>No WA:</b> <?= $no_wa ?></p>
<p><b>Email:</b> <?= $email ?></p>

<h3>Hobi</h3>
<ol>
<?php foreach ($hobi as $h): ?>
<li><?= $h ?></li>
<?php endforeach; ?>
</ol>

<h3>Skills</h3>
<?php foreach ($skills as $skill => $nilai): ?>
<p><?= $skill ?></p>
<div class="skill">
  <div class="skill-bar" style="width:<?= $nilai ?>%"><?= $nilai ?>%</div>
</div>
<?php endforeach; ?>

<h3>Makanan Favorit</h3>
<ul style="list-style:square;">
<?php foreach ($makanan_favorit as $m): ?>
<li><?= $m ?></li>
<?php endforeach; ?>
</ul>

<h3>Minuman Favorit</h3>
<ol type="A">
<?php foreach ($minuman_favorit as $d): ?>
<li><?= $d ?></li>
<?php endforeach; ?>
</ol>

<h3>Riwayat Pendidikan</h3>
<table>
<tr>
<th>Tingkat</th><th>Sekolah</th><th>Mulai</th><th>Lulus</th>
</tr>
<?php foreach ($pendidikan as $p): ?>
<tr>
<td><?= $p[0] ?></td>
<td><?= $p[1] ?></td>
<td><?= $p[2] ?></td>
<td><?= $p[3] ?></td>
</tr>
<?php endforeach; ?>
</table>

<h3>Keinginan 10 Tahun Lagi</h3>
<p>
Hai namaku <?= $nama_panggilan ?>, saat ini tahun <?= $tahun_sekarang ?>,
aku adalah seorang pelajar yang berumur <?= $umur ?> tahun.
10 tahun lagi di tahun <?= $tahun_10 ?>, di umur <?= $umur_10 ?>,
 Aku ingin sukses dan rencana yang akan aku tempuh
adalah belajar dengan sungguh-sungguh dan dapat membanggakan kedua orang tua.
</p>

<br>
<a href="jadwal.php">➡️ Lihat Jadwal</a>

</div>
</body>
</html>
?>