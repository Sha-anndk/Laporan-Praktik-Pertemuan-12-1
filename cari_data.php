<?php
// FILE: cari_data.php

error_reporting(E_ALL & ~E_DEPRECATED); 

// KOREKSI 1: Menggunakan include_once
include_once("koneksi.php");

$dbb = new database();

$dbb->cek_login(); 

// KOREKSI 2: Ambil kriteria dan keyword dari URL
$kriteria = $_GET['kriteria'] ?? 'nama_barang'; // Default kriteria: nama_barang
$keyword = $_GET['keyword'] ?? null;

// Ubah logika pemanggilan fungsi
if(!empty($keyword)){
    // Panggil fungsi tampil_data (yang sudah kita modifikasi di koneksi.php)
    $data_barang = $dbb->tampil_data($kriteria, $keyword); 
} else {
    // Jika tidak ada keyword, tampilkan semua data
    $data_barang = $dbb->tampil_data();
    $keyword = null;
}

// Persiapkan link cetak dengan kriteria dan keyword
$link_cetak = "cetak.php";
if (!empty($keyword)) {
    // Gunakan '&' untuk menambah parameter lain
    $link_cetak .= "?kriteria=" . urlencode($kriteria) . "&keyword=" . urlencode($keyword);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style type="text/css">
        /* ... (CSS Anda di sini) ... */
        body { 
            font-family: Arial, sans-serif;
            max-width: 1000px; 
            margin: 20px auto; 
        }
        
        .header-top { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 10px; 
        }
        .action-area { 
            display: flex; 
            gap: 10px; 
            align-items: center; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            font-size: 13px; 
        }
        
        th, td { 
            border: 1px solid black; 
            padding: 5px 8px; 
            text-align: left; 
        }
        
        .product-image {
            display: block;
            width: 50px;
            height: 50px;
            object-fit: cover;
            margin: auto;
        }

        th:nth-child(1), td:nth-child(1) { width: 5%; text-align: center; }
        th:nth-child(3) { width: 25%; } 
        th:nth-child(4) { width: 8%; } 
        th:nth-child(4), td:nth-child(4) { width: 8%; text-align: center; } 
        /* KOREKSI: Tambah width untuk harga agar rapi */
        th:nth-child(6), td:nth-child(6) { width: 12%; text-align: right; }
        th:nth-child(7), td:nth-child(7) { width: 12%; text-align: right; }
        th:last-child { width: 15%; text-align: center; }

        .footer-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        .search-form { display: flex; gap: 5px; align-items: center; }

    </style>
</head>
<body>

<?php include('menu.php'); ?>

    <div class="header-top">
        
        <div>
            <form action="tambah_data.php" method="get" style="display: inline-block;">
                <input type="submit" value="Tambah Data">
            </form>
            
            <form action="<?php echo $link_cetak; ?>" method="get" target="_blank" style="display: inline-block;">
                <input type="submit" value="Print Data Barang">
            </form>
        </div>
        
        <div class="action-area">
                        <form method="get" action="" class="search-form"> 
                <label for="kriteria">Cari Berdasarkan:</label>
                <select name="kriteria" id="kriteria">
                    <option value="nama_barang" <?php echo ($kriteria == 'nama_barang') ? 'selected' : ''; ?>>Nama Barang</option>
                    <option value="kd_barang" <?php echo ($kriteria == 'kd_barang') ? 'selected' : ''; ?>>Kode Barang</option>
                </select>
                
                <input type="text" name="keyword" placeholder="Masukkan kata kunci..." value="<?php echo htmlspecialchars($keyword ?? ''); ?>">
                <input type="submit" value="Cari">
                <a href="cari_data.php"><input type="button" value="Reset"></a>
            </form>
        </div>
    </div>
    
    <?php
    if(!empty($keyword)){
        echo "<b>Hasil Pencarian Berdasarkan " . htmlspecialchars($kriteria) . ": ".htmlspecialchars($keyword)."</b>";
    }
    ?>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Kode Barang</th> 
            <th>Barang</th>
            <th>Gambar</th> 
            <th>Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Action</th>
        </tr>
        
        <?php
        $no = 1;
        if ($data_barang) {
            foreach($data_barang as $row){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['kd_barang']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                    
                    <td style="text-align: center;">
                        <?php if(!empty($row['gambar_produk'])): ?>
                            <img src="images/<?php echo htmlspecialchars($row['gambar_produk']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['nama_barang']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    
                    <td style="text-align: center;"><?php echo htmlspecialchars($row['stok']); ?></td>
                    
                                        <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                    
                    <td style="text-align: center;"> 
                        <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>">Edit</a> |
                        <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>&action=delete&gambar_lama=<?php echo htmlspecialchars($row['gambar_produk'] ?? ''); ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                    
                </tr>
                <?php
            }
        } else {
            echo '<tr><td colspan="8" style="text-align:center;">Data tidak ditemukan!</td></tr>';
        }
        ?>
    </table>

    <div class="footer-actions">
        
        <div>
            <form action="logout.php" method="post" style="display: inline-block;">
                <input type="submit" value="Keluar Aplikasi">
            </form>
        </div>

        <div>
            <form action="cetak_satuan.php" method="GET" target="_blank" style="display: inline-block;">
                <input type="text" name="kd_barang" placeholder="BRG01" required>
                <input type="submit" value="Print Satuan Barang">
            </form>
        </div>
    </div>
    
</body>
</html>