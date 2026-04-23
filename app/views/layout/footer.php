<style>
/* =========================
   FOOTER MODERN
========================= */
.footer {
    margin-top: 40px;
    padding: 20px 30px;

    background: linear-gradient(135deg, #0ea5e9, #22c55e);
    color: white;

    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;

    font-size: 14px;
    border-radius: 16px 16px 0 0;

    box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
}

/* LEFT */
.footer-left {
    opacity: 0.9;
}

/* RIGHT */
.footer-right {
    opacity: 0.8;
    font-size: 13px;
}

/* RESPONSIVE */
@media(max-width: 600px) {
    .footer {
        flex-direction: column;
        gap: 8px;
        text-align: center;
    }
}
</style>

<div class="footer">
    <div class="footer-left">
        © <?= date('Y') ?> Smart Parking System
    </div>

    <div class="footer-right">
        🚗 Built by Aprizal | IoT Parking System
    </div>
</div>

</body>
</html>