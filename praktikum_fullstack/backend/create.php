<?php
header("Content-Type: application/json");
include "db.php";

// Ambil JSON dari body request
$data = json_decode(file_get_contents("php://input"), true);

// Validasi
if (!$data || !isset($data["nama"]) || !isset($data["nim"])) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Nama dan NIM wajib diisi"
    ]);
    exit;
}

$nama = $data["nama"];
$nim  = $data["nim"];

// Simpan ke database
$stmt = mysqli_prepare($koneksi, "INSERT INTO mahasiswa (nama, nim) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $nama, $nim);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode([
        "success" => true,
        "message" => "Data berhasil disimpan"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Gagal menyimpan: " . mysqli_stmt_error($stmt)
    ]);
}

mysqli_stmt_close($stmt);
?>