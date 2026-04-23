<?php
require_once __DIR__ . '/phpMQTT.php';
require_once __DIR__ . '/../app/models/Parking.php';

use Bluerhinos\phpMQTT;

$server = "broker.hivemq.com";
$port = 1883;
$client_id = "PHPSubscriber-" . rand();

$mqtt = new phpMQTT($server, $port, $client_id);

if (!$mqtt->connect(true, NULL)) {
    exit("Gagal konek MQTT\n");
}

echo "Subscriber aktif...\n";

$topics['parking/aprizal01/entry/rfid'] = ['qos' => 0, 'function' => 'procmsg'];
$topics['parking/aprizal01/exit/rfid']  = ['qos' => 0, 'function' => 'procmsg'];

$mqtt->subscribe($topics, 0);

while ($mqtt->proc()) {}
$mqtt->close();

function procmsg($topic, $msg) {

    $topic = trim($topic);
    $msg   = strtoupper(trim($msg)); // 🔥 penting

    echo "\n====================\n";
    echo "TOPIC: $topic\n";
    echo "UID  : $msg\n";
    echo "====================\n";

    if ($msg == "") {
        echo "❌ UID kosong\n";
        return;
    }

    // ================= ENTRY =================
    if ($topic === "parking/aprizal01/entry/rfid") {

        echo "➡ ENTRY\n";

        $result = Parking::checkIn($msg);

        if ($result) {
            echo "✅ MASUK DB\n";
        } else {
            echo "⚠ SUDAH ADA DI DALAM\n";
        }
    }

    // ================= EXIT =================
    if ($topic === "parking/aprizal01/exit/rfid") {

        echo "⬅ EXIT\n";

        $result = Parking::checkOut($msg);

        if ($result) {
            echo "✅ KELUAR BERHASIL\n";
        } else {
            echo "❌ DATA TIDAK DITEMUKAN\n";
        }
    }
}