<!DOCTYPE html>
<html>
<head>
    <title>Tabungan Bank</title>
</head>
<body>
    <h2>Form Simulasi Tabungan</h2>
    <form method="post">
        Saldo Awal (Rp): <input type="number" name="saldo_awal" value="1000000" required><br><br>
        Jangka Waktu (bulan): <input type="number" name="bulan" required><br><br>
        <input type="submit" name="submit" value="Hitung Saldo Akhir">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $saldo = $_POST['saldo_awal'];
        $bulan = $_POST['bulan'];
        $biaya_admin = 9000;

        for ($i = 1; $i <= $bulan; $i++) {
            // Hitung bunga bulanan
            if ($saldo < 1100000) {
                $bunga = 0.03 / 12; // 3% per tahun
            } else {
                $bunga = 0.04 / 12; // 4% per tahun
            }

            $saldo += $saldo * $bunga; // Tambah bunga
            $saldo -= $biaya_admin;    // Kurangi biaya admin
        }

        echo "<h3>Saldo akhir setelah $bulan bulan adalah: Rp " . number_format($saldo, 2, ',', '.') . "</h3>";
    }
    ?>
</body>
</html>