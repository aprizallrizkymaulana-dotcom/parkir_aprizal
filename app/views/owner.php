<?php include 'layout/header.php'; ?>

<div class="container">

<h2 class="title">Dashboard Owner</h2>

<style>
/* =========================
   GLOBAL LIGHT MODERN
========================= */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f0f9ff, #ecfeff);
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
   CARD MODERN
========================= */
.card {
    background: white;
    padding: 20px;
    border-radius: 18px;
    flex: 1;
    min-width: 200px;

    border: 1px solid #e0f2fe;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.card h3 {
    font-size: 13px;
    color: #6b7280;
}

.card h2 {
    margin-top: 10px;
    color: #22c55e;
    font-size: 26px;
}

/* =========================
   CHART BOX
========================= */
.chart-box {
    background: white;
    padding: 20px;
    border-radius: 18px;
    margin-top: 20px;

    border: 1px solid #e0f2fe;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.chart-box h3 {
    color: #0ea5e9;
}

/* =========================
   TABLE MODERN
========================= */
.table-box {
    margin-top: 20px;
    background: white;
    padding: 20px;
    border-radius: 18px;

    border: 1px solid #e0f2fe;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: linear-gradient(90deg, #0ea5e9, #22c55e);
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
   BUTTON
========================= */
.btn {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
    padding: 8px 15px;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}
</style>

<?php
$total = 0;
$dataTotal = Parking::get('DONE');
while($d = $dataTotal->fetch_assoc()){
    $total += $d['fee'];
}
?>

<!-- CARD -->
<div class="flex">
    <div class="card">
        <h3>Total Pendapatan</h3>
        <h2>Rp<?= number_format($total) ?></h2>
    </div>

    <div class="card">
        <h3>Total Transaksi</h3>
        <h2><?= $done->num_rows ?></h2>
    </div>

    <div class="card">
        <h3>Kendaraan Aktif</h3>
        <h2><?= $in->num_rows ?></h2>
    </div>

    <div class="card">
        <h3>Tanggal</h3>
        <h2><?= date('d M Y') ?></h2>
    </div>
</div>

<!-- CHART -->
<div class="chart-box">
    <h3 style="margin-bottom:10px;">Grafik Pendapatan</h3>
    <canvas id="chart"></canvas>
</div>

<!-- TABLE -->
<div class="table-box">
<h3>Riwayat Transaksi</h3>

<table>
<tr>
    <th>ID</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Durasi</th>
    <th>Biaya</th>
</tr>

<?php while($d = $done->fetch_assoc()): ?>
<tr>
    <td><?= $d['card_id'] ?></td>
    <td><?= $d['checkin_time'] ?></td>
    <td><?= $d['checkout_time'] ?></td>
    <td><?= $d['duration'] ?> jam</td>
    <td>Rp<?= number_format($d['fee']) ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Sen','Sel','Rab','Kam','Jum','Sab','Min'],
        datasets: [{
            label: 'Pendapatan',
            data: [10000,15000,20000,25000,18000,30000,27000],
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.2)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: {
                    color: '#065f46'
                }
            }
        },
        scales: {
            x: {
                ticks: { color: '#065f46' }
            },
            y: {
                ticks: { color: '#065f46' }
            }
        }
    }
});
</script>

<?php include 'layout/footer.php'; ?>