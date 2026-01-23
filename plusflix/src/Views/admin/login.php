<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - MovieFind</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <div style="background:#222; padding:40px; border-radius:8px; width:100%; max-width:400px;">
        <h2 style="text-align:center; margin-bottom:20px;">Admin Login</h2>
        <?php if(isset($error)): ?>
            <p style="color:red; text-align:center;"><?= $error ?></p>
        <?php endif; ?>
        <form action="/admin/login" method="POST">
            <input type="text" name="login" placeholder="Login" required>
            <input type="password" name="password" placeholder="Hasło" required>
            <button type="submit" style="width:100%;">Zaloguj</button>
        </form>
    </div>
</body>
</html>
