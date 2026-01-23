<?php include __DIR__ . '/layout/header.php'; ?>

<div class="container" style="padding-top: 120px; display:flex; gap: 30px;">
    
    <!-- Filters Sidebar -->
    <aside style="width: 250px; flex-shrink:0;">
        <div style="background:var(--card-bg); padding:20px; border-radius:8px; position:sticky; top:100px;">
            <h3>Filtry</h3>
            <form action="/search" method="GET">
                <div style="margin-bottom:15px;">
                    <label style="display:block; color:#ccc; margin-bottom:5px;">Szukaj</label>
                    <input type="text" name="q" value="<?= htmlspecialchars($params['q'] ?? '') ?>" style="width:100%; padding:8px; background:#333; border:none; color:#fff; border-radius:4px;">
                </div>

                <div style="margin-bottom:15px;">
                    <label style="display:block; color:#ccc; margin-bottom:5px;">Kategoria</label>
                    <select name="category" style="width:100%; padding:8px; background:#333; border:none; color:#fff; border-radius:4px;">
                        <option value="">Wszystkie</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($params['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom:15px;">
                    <label style="display:block; color:#ccc; margin-bottom:5px;">Platforma</label>
                    <select name="streaming" style="width:100%; padding:8px; background:#333; border:none; color:#fff; border-radius:4px;">
                        <option value="">Wszystkie</option>
                        <?php foreach($streamings as $st): ?>
                            <option value="<?= $st['id'] ?>" <?= ($params['streaming'] ?? '') == $st['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn-primary" style="width:100%;">Filtruj</button>
            </form>
        </div>
    </aside>

    <!-- Results -->
    <div style="flex:1;">
        <h2 style="margin-bottom:30px;">Wyniki wyszukiwania</h2>
        
        <?php if(!empty($movies)): ?>
            <div class="movie-grid">
                <?php foreach ($movies as $movie): ?>
                    <div class="movie-card">
                        <a href="/movie?id=<?= $movie['id'] ?>">
                            <img src="<?= htmlspecialchars($movie['poster_url'] ?? '/assets/img/placeholder.jpg') ?>" class="movie-poster" alt="<?= htmlspecialchars($movie['title']) ?>">
                            <div class="movie-info">
                                <h3 class="movie-title"><?= htmlspecialchars($movie['title']) ?></h3>
                                <div class="movie-meta">
                                    <span class="star">★ 8.5</span>
                                    <span>•</span>
                                    <span><?= $movie['release_year'] ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding: 50px 0;">
                <h3>Nic nie znaleziono :(</h3>
                <p>Spróbuj zmienić filtry lub wyszukaj inny tytuł.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
