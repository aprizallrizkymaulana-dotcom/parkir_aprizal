<!DOCTYPE html>
<html>
<head>
    <title>Smart Parking</title>
    <style>
/* =========================
   GLOBAL BACKGROUND
========================= */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #f0f9ff, #ecfeff);
}

/* =========================
   HEADER MODERN
========================= */
.header {
    background: linear-gradient(135deg, #0ea5e9, #22c55e);
    color: white;
    padding: 16px 30px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

/* TITLE */
.header h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* RIGHT */
.header-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* =========================
   USER INFO (GLASS)
========================= */
.user {
    font-size: 13px;
    background: rgba(255,255,255,0.2);
    padding: 8px 14px;
    border-radius: 12px;

    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.3);
}

/* =========================
   LOGOUT BUTTON
========================= */
.logout {
    background: white;
    color: #0ea5e9;
    padding: 8px 16px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;

    transition: 0.3s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.logout:hover {
    transform: translateY(-2px);
    background: #e0f2fe;
}

/* =========================
   CONTAINER
========================= */
.container {
    padding: 25px;
}
</style>
</head>

<body>

<div class="header">
    <h1>Smart Parking</h1>

    <div class="header-right">
        <?php if(isset($_SESSION['login'])): ?>
            
            <!-- USER -->
            <div class="user">
                <?= $_SESSION['username'] ?> (<?= $_SESSION['role'] ?>)
            </div>

            <!-- LOGOUT -->
            <a href="?action=logout" class="logout">Logout</a>

        <?php endif; ?>
    </div>
</div>