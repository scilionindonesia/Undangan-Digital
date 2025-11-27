<?php
date_default_timezone_set('Asia/Jakarta');

$nama    = trim($_POST['nama'] ?? '');
$komen   = trim($_POST['komentar'] ?? '');
$pilihan = trim($_POST['pilihan'] ?? '');

if ($nama == '' || $komen == '' || $pilihan == '') {
    exit('INVALID');
}

$waktu = date('d M Y H:i');
$baris = $nama . '|' . $pilihan . '|' . $komen . '|' . $waktu . "\n";

if (file_put_contents('komentar.txt', $baris, FILE_APPEND | LOCK_EX) === false) {
    exit('ERROR');
}


$classPilihan = ($pilihan == "Hadir") ? "hadir" : "tidak-hadir";

echo "
<div class='komentar'>
    <div class='info'>
        <strong>" . htmlspecialchars($nama) . "</strong>
        <span class='$classPilihan'>" . htmlspecialchars($pilihan) . "</span>
    </div>
    <p>" . nl2br(htmlspecialchars($komen)) . "</p>
    <span class='waktu'>(" . htmlspecialchars($waktu) . ")</span>
</div>
";
