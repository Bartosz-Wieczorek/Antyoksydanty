<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Filmy - Admin MovieFind</title>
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
            <li><a href="/admin/movies" class="active">Filmy</a></li>
            <li><a href="/admin/categories">Kategorie</a></li>
            <li><a href="/admin/streamings">Platformy</a></li>
            <li><a href="/admin/comments">Komentarze</a></li>
            <li><a href="/admin/ratings">Oceny</a></li>
        </ul>
        <div style="margin-top:auto; padding-top:40px;"><a href="/admin/logout" style="color:#666;">Wyloguj się</a></div>
    </aside>

    <main class="admin-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:40px;">
            <h1 style="font-size: 2rem;">Lista Filmów</h1>
            <a href="/admin/movies/create" class="btn-primary">Dodaj Film</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tytuł</th>
                        <th>Rok</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movies as $movie): ?>
                    <tr>
                        <td style="display:flex; align-items:center; gap:15px;">
                            <img src="<?= htmlspecialchars($movie['poster_url'] ?? '') ?>" style="width:40px; height:60px; object-fit:cover; border-radius:4px; background:#333;">
                            <strong><?= htmlspecialchars($movie['title']) ?></strong>
                        </td>
                        <td><?= $movie['release_year'] ?></td>
                        <td>
                            <a href="/admin/movies/edit?id=<?= $movie['id'] ?>" style="color: #fff; margin-right: 15px;">Edytuj</a>
                            <form action="/admin/movies/delete" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                                <button type="submit" style="background:none; border:none; color: var(--accent-color); cursor:pointer;" onclick="return confirm('Usunąć?')">Usuń</button>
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
