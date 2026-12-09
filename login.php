<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: #eef1f6;
            color: #1c2430;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            border: 1px solid #d5dbe5;
            border-top: 5px solid #1f3864;
            border-radius: 6px;
            padding: 32px 28px;
        }

        h1 {
            margin: 0 0 4px;
            color: #1f3864;
            text-align: center;
        }

        .subjudul {
            margin: 0 0 24px;
            font-size: 14px;
            color: #5b6675;
            text-align: center;
        }

        .pesan {
            margin: 0 0 18px;
            padding: 10px 12px;
            font-size: 14px;
            border-left: 4px solid;
            border-radius: 3px;
        }
        .pesan.error { 
            background: #fdecea; 
            border-color: #c62828; 
            color: #7f1d1d; 
        }

        .pesan.sukses { 
            background: #e6f4ea; 
            border-color: #2e7d32; 
            color: #1b4d1f; 
        }

        .pesan.info { 
            background: #e8f0fb; 
            border-color: #1f3864; 
            color: #1f3864; 
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            font-size: 15px;
            border: 1px solid #aab3c2;
            border-radius: 4px;
        }

        input:focus {
            outline: 3px solid #9db7e5;
            border-color: #1f3864;
        }

        button {
            width: 100%;
            padding: 11px;
            font-size: 15px;
            font-weight: bold;
            color: #ffffff;
            background: #1f3864;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background: #162a4d; }
        button:focus-visible { outline: 3px solid #9db7e5; outline-offset: 2px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Login</h1>
        <p class="subjudul">Sistem Informasi Perpustakaan</p>

        <?php if ($error) { ?>
            <p class="pesan error"><?= htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="pesan sukses">Anda telah berhasil logout.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="pesan info">Silakan login terlebih dahulu.</p>
        <?php } ?>

        <form action="proses_login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50"
                   autocomplete="username" autofocus required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100"
                   autocomplete="current-password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>