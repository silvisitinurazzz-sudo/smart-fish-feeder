
<?php
require 'config.php';
require 'functions.php';

$page = 'stock';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['feed_name'] ?? '');
    $qty = (float)($_POST['quantity_kg'] ?? 0);
    $minimum = (float)($_POST['minimum_kg'] ?? 0);

    if ($name === '' || $qty < 0 || $minimum < 0) {
        $error = 'Isi nama pakan dan jumlah dengan benar.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO feed_stock
            (feed_name, quantity_kg, minimum_kg)
            VALUES (?, ?, ?)"
        );

        $stmt->execute([$name, $qty, $minimum]);

        add_notification(
            $pdo,
            'Stok pakan ditambahkan',
            "$name ditambahkan sebanyak $qty kg."
        );

        redirect('stock.php');
    }
}

$rows = $pdo->query(
    "SELECT * FROM feed_stock ORDER BY id DESC"
)->fetchAll();

require 'header.php';
?>

<section class="card">
    <h3>Tambah Persediaan Pakan</h3>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <label>
            Nama pakan
            <input name="feed_name" required
                placeholder="Contoh: Pelet ikan">
        </label>

        <label>
            Jumlah (kg)
            <input type="number" step="0.01"
                min="0" name="quantity_kg" required>
        </label>

        <label>
            Batas minimum (kg)
            <input type="number" step="0.01"
                min="0" name="minimum_kg" value="1" required>
        </label>

        <button class="btn" type="submit">
            Simpan Stok
        </button>
    </form>
</section>

<section class="card">
    <h3>Daftar Persediaan</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Pakan</th>
                    <th>Jumlah</th>
                    <th>Batas Minimum</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rows as $r): ?>

                    <?php
                    $qty = (float)$r['quantity_kg'];
                    $minimum = (float)$r['minimum_kg'];

                    if ($qty <= 0) {
                        $status = 'Habis';
                        $bg = '#FEE2E2';
                        $color = '#B91C1C';
                    } elseif ($qty <= $minimum) {
                        $status = 'Menipis';
                        $bg = '#FEF3C7';
                        $color = '#B45309';
                    } else {
                        $status = 'Mencukupi';
                        $bg = '#D1FAE5';
                        $color = '#047857';
                    }
                    ?>

                    <tr>
                        <td><?= e($r['feed_name']) ?></td>

                        <td>
                            <?= e(number_format($qty, 2)) ?> kg
                        </td>

                        <td>
                            <?= e(number_format($minimum, 2)) ?> kg
                        </td>

                        <td>
                            <span class="pill"
                                style="background:<?= $bg ?>;
                                color:<?= $color ?>;">
                                <?= $status ?>
                            </span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (!$rows): ?>
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada data persediaan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require 'footer.php'; ?>
