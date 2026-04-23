<?php include 'layout/header.php'; ?>

<div class="container">

<h2 class="title">Dashboard Petugas</h2>

<style>
/* =========================
   GLOBAL LIGHT MODERN
========================= */
body {
    background: linear-gradient(135deg, #f0fdf4, #ecfeff);
    font-family: 'Segoe UI', sans-serif;
    color: #1f2937;
}

/* TITLE */
.title {
    margin-bottom: 20px;
    font-weight: 600;
    color: #0ea5e9;
}

/* FLEX */
.flex {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

/* =========================
   CARD MODERN CERAH
========================= */
.card {
    background: white;
    padding: 20px;
    border-radius: 18px;
    flex: 1;
    min-width: 200px;

    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: 0.3s;

    border: 1px solid #e0f2fe;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.card h2 {
    margin-top: 10px;
    color: #22c55e;
    font-size: 26px;
}

/* =========================
   TABLE BOX
========================= */
.table-box {
    background: white;
    padding: 20px;
    border-radius: 18px;
    margin-top: 20px;

    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #e0f2fe;
}

/* TITLE TABLE */
h3 {
    margin-bottom: 10px;
    background: linear-gradient(90deg, #0ea5e9, #22c55e);
    color: white;
    padding: 10px;
    border-radius: 10px;
    font-size: 15px;
}

/* =========================
   TABLE MODERN
========================= */
table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 10px;
}

th {
    background: #0ea5e9;
    color: white;
}

td, th {
    padding: 12px;
    text-align: center;
}

tr {
    transition: 0.2s;
}

tr:nth-child(even) {
    background: #f0f9ff;
}

tr:hover {
    background: #e0f2fe;
}

/* =========================
   BUTTON MODERN
========================= */
a.btn {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
    padding: 6px 14px;
    text-decoration: none;
    border-radius: 10px;
    transition: 0.3s;
    font-size: 13px;
    display: inline-block;
}

a.btn:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #16a34a, #15803d);
}
</style>

<!-- CARD INFO -->
<div class="flex">
    <div class="card">
        Kendaraan Aktif
        <h2><?= $in->num_rows ?></h2>
    </div>

    <div class="card">
        Transaksi Hari Ini
        <h2><?= $done->num_rows ?></h2>
    </div>

    <div class="card">
        Pendapatan
        <h2>
        Rp<?php 
        $total = 0;
        $dataTotal = Parking::get('DONE');
        while($d = $dataTotal->fetch_assoc()){
            $total += $d['fee'];
        }
        echo number_format($total);
        ?>
        </h2>
    </div>
</div>

<!-- CHECK IN -->
<div class="table-box">
<h3>Kendaraan Masuk (Check-In)</h3>

<table>
<tr>
    <th>No</th>
    <th>Card ID</th>
    <th>Waktu Masuk</th>
    <th>Status</th>
</tr>

<?php $no = 1; ?>
<?php while($d = $in->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['card_id'] ?></td>
    <td><?= $d['checkin_time'] ?></td>
    <td><?= $d['status'] ?></td>
</tr>
<?php endwhile; ?>

<?php if($in->num_rows == 0): ?>
<tr><td colspan="4">Belum ada kendaraan masuk</td></tr>
<?php endif; ?>

</table>
</div>

<!-- CHECK OUT -->
<div class="table-box">
<h3>Kendaraan Keluar (Check-Out)</h3>

<table>
<tr>
    <th>No</th>
    <th>Card ID</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Durasi</th>
    <th>Biaya</th>
    <th>Aksi</th>
</tr>

<?php $no = 1; ?>
<?php while($d = $out->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['card_id'] ?></td>
    <td><?= $d['checkin_time'] ?></td>
    <td><?= $d['checkout_time'] ?></td>
    <td><?= $d['duration'] ?> jam</td>
    <td>Rp<?= number_format($d['fee']) ?></td>
    <td>
        <a class="btn" href="?action=buka&id=<?= $d['id'] ?>">BUKA</a>
    </td>
</tr>
<?php endwhile; ?>

<?php if($out->num_rows == 0): ?>
<tr><td colspan="7">Belum ada kendaraan keluar</td></tr>
<?php endif; ?>

</table>
</div>

<!-- LOG -->
<div class="table-box">
<h3>Log Aktivitas Parkir</h3>

<table>
<tr>
    <th>No</th>
    <th>Card ID</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Durasi</th>
    <th>Biaya</th>
</tr>

<?php $no = 1; ?>
<?php while($d = $done->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['card_id'] ?></td>
    <td><?= $d['checkin_time'] ?></td>
    <td><?= $d['checkout_time'] ?></td>
    <td><?= $d['duration'] ?> jam</td>
    <td>Rp<?= number_format($d['fee']) ?></td>
</tr>
<?php endwhile; ?>

<?php if($done->num_rows == 0): ?>
<tr><td colspan="6">Belum ada riwayat</td></tr>
<?php endif; ?>

</table>
</div>

</div>

<?php include 'layout/footer.php'; ?>