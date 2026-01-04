<?php
session_start();
if ($_SESSION['status'] != "login") { header("Location: login.php"); exit(); }
include '../koneksi/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Kopi Besemah</title>
    <!-- CSS Internal untuk format cetak -->
    <style>
        body { font-family: 'Times New Roman', Times, serif; padding: 40px; color: #000; }
        
        /* Styling Header Kop Surat */
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0; font-size: 14px; }
        
        /* Styling Tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; font-size: 14px; }
        th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        td { vertical-align: top; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Tanda Tangan */
        .signature { margin-top: 50px; text-align: right; width: 100%; }
        .signature div { display: inline-block; text-align: center; width: 200px; }
        .signature .name { margin-top: 70px; font-weight: bold; text-decoration: underline; }
        
        /* Tombol Print (Hilang saat dicetak) */
        .no-print { margin-bottom: 20px; text-align: right; }
        .btn-print { 
            background-color: #3E2723; color: white; border: none; padding: 10px 20px; 
            cursor: pointer; font-family: sans-serif; border-radius: 5px; font-weight: bold;
        }
        .btn-print:hover { background-color: #5D4037; }

        @media print {
            .no-print { display: none; }
            @page { margin: 0; size: auto; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- Tombol Cetak -->
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ CETAK DOKUMEN</button>
        <button onclick="window.close()" style="background: #ccc; border:none; padding:10px; border-radius:5px; cursor:pointer; margin-left:10px;">Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="header">
        <h1>KOPI BESEMAH PAGARALAM</h1>
        <p>Jl. Laskar Wanita Mentarjo, Pagaralam, Sumatera Selatan</p>
        <p>Telp/WA: 0812-3456-7890 | Email: admin@kopibesemah.com</p>
    </div>

    <h3 style="text-align: center;">LAPORAN REKAPITULASI PENJUALAN</h3>
    <p>Periode Cetak: <?= date('d F Y'); ?></p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Pelanggan</th>
                <th width="25%">Produk</th>
                <th width="10%">Qty</th>
                <th width="15%">Total (Rp)</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_pendapatan = 0;
            // Ambil hanya yang statusnya SELESAI agar laporan valid (uang sudah masuk)
            $query = mysqli_query($conn, "SELECT tb_pesanan.*, tb_produk.nama_produk 
                                          FROM tb_pesanan 
                                          JOIN tb_produk ON tb_pesanan.id_produk = tb_produk.id_produk 
                                          WHERE status = 'Selesai'
                                          ORDER BY tanggal_pesan DESC");
            
            if(mysqli_num_rows($query) > 0){
                while($row = mysqli_fetch_assoc($query)) {
                    $total_pendapatan += $row['total_harga'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_pesan'])); ?></td>
                <td><?= $row['nama_pelanggan']; ?></td>
                <td><?= $row['nama_produk']; ?></td>
                <td class="text-center"><?= $row['jumlah']; ?></td>
                <td class="text-right"><?= number_format($row['total_harga'],0,',','.'); ?></td>
                <td class="text-center"><?= $row['status']; ?></td>
            </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='7' class='text-center'>Belum ada data penjualan selesai.</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">TOTAL PENDAPATAN</th>
                <th class="text-right">Rp. <?= number_format($total_pendapatan, 0, ',', '.'); ?></th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <div>
            <p>Pagaralam, <?= date('d F Y'); ?></p>
            <br><br><br>
            <p class="name"><?= $_SESSION['nama_admin']; ?></p>
            <p>Administrator</p>
        </div>
    </div>

</body>
</html>