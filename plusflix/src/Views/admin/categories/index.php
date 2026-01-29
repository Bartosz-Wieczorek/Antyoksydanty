<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kategorie - Admin MovieFind</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { background: #000; }
        .admin-nav { list-style: none; padding: 0; margin-top: 40px; }
        .admin-nav li { margin-bottom: 20px; }
        .admin-nav a { font-size: 1.1rem; color: #888; display: flex; align-items: center; gap: 10px; }
        .admin-nav a.active { color: #fff; border-left: 3px solid var(--accent-color); padding-left: 17px; }
        .admin-nav a:hover { color: #fff; }
    </style>
</head>
<body class="admin-layout">

    <aside class="admin-sidebar">
        <a href="/" class="logo" style="display:block; margin-bottom: 40px;">MovieFind</a>
        <ul class="admin-nav">
            <li><a href="/admin">Ogólny</a></li>
            <li><a href="/admin/movies">Filmy</a></li>
            <li><a href="/admin/categories" class="active">Kategorie</a></li>
            <li><a href="/admin/streamings">Platformy</a></li>
            <li><a href="/admin/comments">Komentarze</a></li>
            <li><a href="/admin/ratings">Oceny</a></li>
        </ul>
        <div style="margin-top:auto; padding-top:40px;"><a href="/admin/logout" style="color:#666;">Wyloguj się</a></div>
    </aside>

    <main class="admin-content">
        <h1 style="font-size: 2rem; margin-bottom: 40px;">Zarządzaj Kategoriami</h1>

        <div style="background:var(--card-bg); padding:20px; border-radius:8px; margin-bottom:30px;">
            <form action="/admin/categories/create" method="POST" style="display:flex; gap:10px;">
                <input type="text" name="name" placeholder="Nazwa nowej kategorii" required style="flex:1; padding:10px; background:#333; border:none; color:#fff;">
                <button type="submit" class="btn-primary">Dodaj</button>
            </form>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>ID</th><th>Nazwa</th><th style="text-align:right;">Akcje</th></tr>
                </thead>
                <tbody>
                    <?php foreach($categories as $cat): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td><?= htmlspecialchars($cat['name']) ?></td>
                            <td style="text-align:right;">
                                <form action="/admin/categories/delete" method="POST" onsubmit="return confirm('Czy na pewno usunąć?');" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                                    <button type="submit" style="background:none; border:none; color:red; cursor:pointer;">Usuń</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
