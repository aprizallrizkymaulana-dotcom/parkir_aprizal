<!DOCTYPE html>
<html>
<head>
    <title>Login - Smart Parking</title>

    <style>
/* =========================
   GLOBAL
========================= */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    /* BACKGROUND MODERN */
    background: linear-gradient(135deg, #0ea5e9, #22c55e);
}

/* =========================
   CONTAINER
========================= */
.wrapper {
    display: flex;
    width: 800px;
    height: 480px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0,0,0,0.3);
}

/* =========================
   LEFT SIDE (BRANDING)
========================= */
.left {
    flex: 1;
    background: linear-gradient(135deg, #0284c7, #16a34a);
    color: white;
    padding: 40px;

    display: flex;
    flex-direction: column;
    justify-content: center;
}

.left h1 {
    margin: 0;
    font-size: 28px;
}

.left p {
    margin-top: 10px;
    font-size: 14px;
    opacity: 0.9;
}

/* =========================
   RIGHT SIDE (FORM)
========================= */
.right {
    flex: 1;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    padding: 40px;

    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* TITLE */
.title {
    font-size: 22px;
    font-weight: 600;
    color: #0ea5e9;
}

.subtitle {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 20px;
}

/* =========================
   INPUT
========================= */
label {
    font-size: 13px;
    color: #374151;
}

.input-group {
    position: relative;
}

input {
    width: 100%;
    padding: 12px 14px;
    margin-top: 5px;
    margin-bottom: 15px;

    border-radius: 12px;
    border: 1px solid #e5e7eb;

    outline: none;
    transition: 0.3s;
    font-size: 14px;
}

input:focus {
    border: 1px solid #0ea5e9;
    box-shadow: 0 0 8px rgba(14,165,233,0.3);
}

/* =========================
   BUTTON
========================= */
button {
    width: 100%;
    padding: 12px;

    background: linear-gradient(135deg, #0ea5e9, #22c55e);
    border: none;
    color: white;

    border-radius: 12px;
    font-size: 14px;
    cursor: pointer;

    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* =========================
   ERROR
========================= */
.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 12px;
    font-size: 13px;
}

/* =========================
   ICON
========================= */
.icon {
    font-size: 50px;
    margin-bottom: 15px;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width: 768px) {
    .wrapper {
        flex-direction: column;
        width: 90%;
        height: auto;
    }

    .left {
        display: none;
    }
}
    </style>
</head>

<body>

<div class="wrapper">

    <!-- LEFT -->
    <div class="left">
        <h1>Smart Parking</h1>
        <p>Sistem parkir modern berbasis RFID & IoT untuk manajemen kendaraan otomatis.</p>
    </div>

    <!-- RIGHT -->
    <div class="right">

        <div class="title">Login Sistem</div>
        <div class="subtitle">Masuk untuk mengelola parkir</div>

        <?php if(isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Masuk</button>
        </form>

    </div>

</div>

</body>
</html>