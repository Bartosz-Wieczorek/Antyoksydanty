<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= isset($movie) ? 'Edycja' : 'Dodawanie' ?> Filmu - Admin</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { background: #000; }
        .admin-nav { list-style: none; padding: 0; margin-top: 40px; }
        .admin-nav li { margin-bottom: 20px; }
        .admin-nav a { font-size: 1.1rem; color: #888; display: flex; align-items: center; gap: 10px; }
        .admin-nav a.active { color: #fff; border-left: 3px solid var(--accent-color); padding-left: 17px; }
        .admin-nav a:hover { color: #fff; }
        label { display:block; margin-bottom: 8px; color: #ccc; }
        .form-group { margin-bottom: 20px; }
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
        <h1 style="font-size: 2rem; margin-bottom: 40px;"><?= isset($movie) ? 'Edytuj Film' : 'Dodaj Nowy Film' ?></h1>

        <form action="<?= isset($movie) ? '/admin/movies/edit' : '/admin/movies/create' ?>" method="POST" style="max-width: 600px;">
            <?php if (isset($movie)): ?>
                <input type="hidden" name="id" value="<?= $movie['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Tytuł filmu</label>
                <input type="text" name="title" value="<?= $movie['title'] ?? '' ?>" required>
            </div>

            <div class="form-group">
                <label>Opis fabuły</label>
                <textarea name="description" rows="5"><?= $movie['description'] ?? '' ?></textarea>
            </div>

            <div class="form-group" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div>
                    <label>Rok produkcji</label>
                    <input type="number" name="release_year" value="<?= $movie['release_year'] ?? date('Y') ?>">
                </div>
                <div>
                    <label>URL Plakatu</label>
                    <input type="text" name="poster_url" value="<?= $movie['poster_url'] ?? '' ?>">
                </div>
            </div>

            <!-- Categories & Streamings -->
            <div class="form-group" style="margin-top:20px;">
                <label>Kategorie</label>
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                    <?php 
                        $selectedCats = $movie['category_ids'] ?? [];
                        foreach ($categories as $cat): 
                    ?>
                        <label style="display:inline-flex; align-items:center; gap:5px; background:#1a1a1a; padding:5px 10px; border-radius:4px; cursor:pointer;">
                            <input type="checkbox" name="categories[]" value="<?= $cat['id'] ?>" <?= in_array($cat['id'], $selectedCats) ? 'checked' : '' ?>>
                            <span style="color:#fff;"><?= htmlspecialchars($cat['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group" style="margin-top:20px;">
                <label>Platformy Streamingowe (Zaznacz aby dodać)</label>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <?php 
                        $selectedStreamings = $movie['streaming_ids'] ?? [];
                        // $mappedStreamings passed from edit, might be empty in create
                    ?>
                    <?php foreach ($streamings as $st): 
                         $isChecked = in_array($st['id'], $selectedStreamings);
                         $url = $isChecked && isset($mappedStreamings[$st['id']]) ? $mappedStreamings[$st['id']]['url_to_watch'] : '';
                         $season = $isChecked && isset($mappedStreamings[$st['id']]) ? $mappedStreamings[$st['id']]['season_info'] : '';
                    ?>
                        <div style="background:#1a1a1a; padding:10px; border-radius:4px;">
                            <label style="display:inline-flex; align-items:center; gap:5px; padding-bottom:10px; border-bottom:1px solid #333; width:100%; margin-bottom:10px; cursor:pointer;">
                                <input type="checkbox" name="streamings[<?= $st['id'] ?>][selected]" value="1" <?= $isChecked ? 'checked' : '' ?> onchange="this.closest('div').querySelectorAll('.details-input').forEach(i => i.style.display = this.checked ? 'block' : 'none')">
                                <span style="font-weight:bold; color:#fff;"><?= htmlspecialchars($st['name']) ?></span>
                            </label>
                            
                            <div class="details-input" style="display: <?= $isChecked ? 'block' : 'none' ?>; padding-left:25px;">
                                <label style="font-size:0.8rem;">Link do oglądania:</label>
                                <input type="text" name="streamings[<?= $st['id'] ?>][url]" value="<?= htmlspecialchars($url) ?>" placeholder="https://..." style="margin-bottom:5px;">
                                
                                <label style="font-size:0.8rem;">Dostępne sezony (np. 1-3):</label>
                                <input type="text" name="streamings[<?= $st['id'] ?>][season_info]" value="<?= htmlspecialchars($season) ?>" placeholder="Sezon 1, 2...">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="btn-primary" style="width:100%; margin-top:20px;">
                <?= isset($movie) ? 'Zapisz Zmiany' : 'Opublikuj Film' ?>
            </button>
        </form>
    </main>
</body>
</html>
