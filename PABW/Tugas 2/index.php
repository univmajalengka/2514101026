<?php

// Fungsi untuk menghitung diskon
function hitungDiskon($totalBelanja) {
    $diskon = 0;

    if ($totalBelanja >= 100000) {
        $diskon = 0.1 * $totalBelanja;
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;
    }

    return $diskon;
}

// Contoh total belanja
$totalBelanja = 120000;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $totalBelanja = (int) $_POST["totalBelanja"];
}

// Memanggil fungsi untuk menghitung diskon
$diskon = hitungDiskon($totalBelanja);

// Menghitung total pembayaran
$totalBayar = $totalBelanja - $diskon;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <header>
        <p class="subtitle">SIMPLE POS / DISCOUNT CALCULATOR</p>
        <h1>Aplikasi Kasir</h1>
        <p>Hitung diskon belanja dengan mudah.</p>
    </header>

    <main>

        <section class="calculator">
            <h2>Kalkulator Diskon</h2>
            <p>Masukkan nominal total belanja untuk menghitung diskon.</p>

            <form method="POST">
                <label for="totalBelanja">Total Belanja (Rp)</label>

                <input
                    type="number"
                    id="totalBelanja"
                    name="totalBelanja"
                    min="0"
                    value="<?php echo $totalBelanja; ?>"
                    required
                >

                <button type="submit">Hitung Diskon</button>
            </form>

            <div class="result">
                <div class="result-row">
                    <span>Total Belanja</span>
                    <strong>Rp <?php echo number_format($totalBelanja, 0, ',', '.'); ?></strong>
                </div>

                <div class="result-row">
                    <span>Potongan Harga</span>
                    <strong class="discount">
                        Rp <?php echo number_format($diskon, 0, ',', '.'); ?>
                    </strong>
                </div>

                <div class="total">
                    <span>Total Pembayaran</span>
                    <h2>Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></h2>
                </div>
            </div>
        </section>

        <section class="rules">
            <h2>Ketentuan Diskon</h2>

            <div class="rule-row">
                <span>Di bawah Rp50.000</span>
                <strong>0%</strong>
            </div>

            <div class="rule-row">
                <span>Rp50.000 - Rp99.999</span>
                <strong>5%</strong>
            </div>

            <div class="rule-row">
                <span>Rp100.000 ke atas</span>
                <strong>10%</strong>
            </div>
        </section>

    </main>

    <footer>
        Aplikasi Kasir Sederhana | PABW
    </footer>

</div>

</body>
</html>