<?php
// FILE: autocomplete_data.php

include_once("koneksi.php");
$dbb = new database();

header('Content-Type: application/json');

// Ambil kriteria dan keyword (disini JQuery UI menggunakan 'term' sebagai input)
$kriteria = $_GET['kriteria'] ?? 'nama_barang';
$keyword = $_GET['term'] ?? ''; // JQuery UI menggunakan 'term'

$results = [];

if (!empty($keyword)) {
    // Panggil fungsi tampil_data yang sudah kita modifikasi
    $data_barang = $dbb->tampil_data($kriteria, $keyword);
    
    foreach ($data_barang as $item) {
        $label = "";
        
        // Tentukan label yang akan ditampilkan di dropdown Autocomplete
        if ($kriteria == 'nama_barang') {
            $label = $item['nama_barang'] . " (" . $item['kd_barang'] . ")";
        } else { // kriteria == 'kd_barang'
            $label = $item['kd_barang'] . " - " . $item['nama_barang'];
        }
        
        $results[] = [
            'label' => $label,
            'value' => $item[$kriteria] // Nilai yang diisikan ke input setelah dipilih
        ];
    }
}

// Kembalikan hasilnya dalam format JSON
echo json_encode($results);
?>