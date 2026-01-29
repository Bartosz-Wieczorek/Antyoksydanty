<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moderacja Ocen - MovieFind Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { background: #000; }
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background: #0f0f0f; padding: 20px; border-right: 1px solid #222; }
        .admin-content { flex: 1; padding: 40px; background: #050505; }
        .admin-nav { list-style: none; padding: 0; }
        .admin-nav li { margin-bottom: 20px; }
        .admin-nav a { color: #888; display: flex; align-items: center; gap: 10px; }
        .admin-nav a.active { color: #fff; border-left: 3px solid var(--accent-color); padding-left: 17px; }
        .admin-nav a:hover { color: #fff; }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: #111; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #222; }
        th { background: #1a1a1a; color: #fff; }
        tr:hover { background: #151515; }
        .btn-sm { padding: 5px 10px; font-size: 0.8rem; }
        .btn-danger { background: #e50914; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body class="admin-layout">

    <aside class="admin-sidebar">
        <a href="/" class="logo" style="display:block; margin-bottom: 40px;">MovieFind</a>
        <ul class="admin-nav">
            <li><a href="/admin">Ogólny</a></li>
            <li><a href="/admin/movies">Filmy</a></li>
            <li><a href="/admin/categories">Kategorie</a></li>
            <li><a href="/admin/streamings">Platformy</a></li>
            <li><a href="/admin/comments">Komentarze</a></li>
            <li><a href="/admin/ratings" class="active">Oceny</a></li>
        </ul>
        <div style="margin-top: auto; padding-top: 40px;">
            <a href="/admin/logout" style="color: #666;">Wyloguj się</a>
        </div>
    </aside>

    <main class="admin-content">
        <h1 style="margin-bottom: 30px;">Moderacja Ocen</h1>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Użytkownik</th>
                        <th>Film</th>
                        <th>Ocena</th>
                        <th>Data</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($ratings)): ?>
                        <tr><td colspan="6">Brak ocen.</td></tr>
                    <?php else: ?>
                        <?php foreach($ratings as $rating): ?>
                        <tr>
                            <td><?= $rating['user_id'] . '-' . $rating['movie_id'] ?></td>
                            <td class="text-accent"><?= htmlspecialchars($rating['username']) ?></td>
                            <td><?= htmlspecialchars($rating['movie_title']) ?></td>
                            <td><span class="star" style="color:#ffc107;">★</span> <?= $rating['rating'] ?>/10</td>
                            <td style="color:#666; font-size:0.9rem;"><?= $rating['created_at'] ?></td>
                            <td>
                                <form action="/admin/ratings/delete" method="POST" onsubmit="return confirm('Czy na pewno usunąć tę ocenę?');">
                                    <input type="hidden" name="id" value="<?= $rating['user_id'] . '-' . $rating['movie_id'] ?>">
                                    <button type="submit" class="btn-danger btn-sm">Usuń</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
