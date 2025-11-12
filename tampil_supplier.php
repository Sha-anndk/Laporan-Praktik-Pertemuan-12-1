<?php
error_reporting(E_ALL & ~E_DEPRECATED); 
include("koneksi.php");
$dbb = new database();
$dbb->cek_login(); 

// PENCARIAN
if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
    $data_supplier = $dbb->cari_data_supplier($cari); 
} else {
    $data_supplier = $dbb->tampil_data_supplier();
    $cari = null;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Supplier</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 20px auto; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .action-area { display: flex; gap: 10px; align-items: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        th, td { border: 1px solid black; padding: 5px 8px; text-align: left; }
        td:last-child { text-align: center; }
    </style>
</head>
<body>

    <div style="margin-bottom:10px; padding:10px; background-color:#f0f0f0; border:1px solid #ccc;">
        <b>Beranda</b> | 
        <a href="cari_data.php">Data Barang</a> | 
        <a href="tampil_customer.php">Data Customer</a> | 
        <a href="tampil_supplier.php">Data Supplier</a> |
        <a href="logout.php" style="color:red; float:right;">Keluar Aplikasi</a>
    </div>

    <div class="header-top">
        
        <div>
            <form action="tambah_supplier.php" method="get" style="display: inline-block;">
                <input type="submit" value="Tambah Data">
            </form>
        </div>
        
        <div class="action-area">
            <form method="get" action=""> 
                Cari Nama Supplier
                <input type="text" name="cari" value="<?php echo htmlspecialchars($cari ?? ''); ?>">
                <input type="submit" value="Cari">
            </form>
        </div>
    </div>
    
    <?php
    if(isset($_GET['cari']) && !empty($cari)){
        echo "<b>Hasil Pencarian : ".htmlspecialchars($cari)."</b>";
    }
    ?>

    <table border="1">
        <tr>
            <th>ID Supplier</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
        
        <?php
        if ($data_supplier) {
            foreach($data_supplier as $row){
                ?>
                <tr>
                    <td><?php echo $row['id_supplier']; ?></td>
                    <td><?php echo $row['nama_supplier']; ?></td>
                    <td><?php echo $row['alamat_supplier']; ?></td>
                    <td><?php echo $row['telepon_supplier']; ?></td>
                    <td><?php echo $row['email_supplier']; ?></td>
                    <td><?php echo $row['pass_supplier']; ?></td>
                    <td> 
                        <a href="edit_supplier.php?id=<?php echo $row['id_supplier']; ?>">Edit</a>
                        <a href="proses_supplier.php?id=<?php echo $row['id_supplier']; ?>&action=delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo '<tr><td colspan="7" style="text-align:center;">Data tidak ditemukan!</td></tr>';
        }
        ?>
    </table>
    
</body>
</html>