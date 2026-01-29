<?php include __DIR__ . '/layout/header.php'; ?>

<div class="container" style="padding-top: 120px; padding-bottom:60px;">
    <h1>Twoje Ulubione Filmy</h1>
    
    <?php if (empty($favorites)): ?>
        <p>Nie masz jeszcze żadnych ulubionych filmów. <a href="/">Przeglądaj filmy</a></p>
    <?php else: ?>
        <div class="movie-grid">
            <?php foreach ($favorites as $movie): ?>
                <div class="movie-card">
                    <img src="<?= htmlspecialchars($movie['poster_url'] ?? '/assets/img/placeholder.jpg') ?>" class="movie-poster" alt="<?= htmlspecialchars($movie['title']) ?>">
                    <div class="movie-info">
                        <h3 class="movie-title"><?= htmlspecialchars($movie['title']) ?></h3>
                        <div class="movie-meta">
                            <span><?= $movie['release_year'] ?></span>
                            <!-- Categories could be fetched if we want completeness, but keeping it simple -->
                        </div>
                        <a href="/movie?id=<?= $movie['id'] ?>" class="btn-primary" style="margin-top:10px; text-align:center; display:block;">Szczegóły</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
