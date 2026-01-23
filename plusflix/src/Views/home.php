<?php include __DIR__ . '/layout/header.php'; ?>

<div class="hero">
    <h1>Znajdź idealny film na<br><span class="text-accent">wieczór</span></h1>
    <p>Przeszukuj bazę filmów, sprawdzaj oceny i dowiedz się, na jakiej platformie streamingowej dostępny jest wybrany tytuł.</p>
    
    <form action="/search" method="GET" style="display:flex; gap:10px; width:100%; max-width:500px;">
        <input type="text" name="q" placeholder="Wpisz tytuł filmu..." style="border-radius:50px; border:none; background:rgba(255,255,255,0.1); backdrop-filter:blur(5px);">
        <button type="submit" class="btn-primary">Szukaj</button>
    </form>
</div>

<div class="container">
    <?php if(!empty($movies)): ?>
        <h2 class="grid-title">Polecane Filmy</h2>
        <div class="movie-grid">
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <a href="/movie?id=<?= $movie['id'] ?>">
                        <img src="<?= htmlspecialchars($movie['poster_url'] ?? '/assets/img/placeholder.jpg') ?>" class="movie-poster" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <div class="movie-info">
                            <h3 class="movie-title"><?= htmlspecialchars($movie['title']) ?></h3>
                            <div class="movie-meta">
                                <span class="star">★ 8.5</span> <!-- Mock rating for visual -->
                                <span>•</span>
                                <span><?= $movie['release_year'] ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align:center; padding: 100px 0;">
             <h3>Brak filmów w bazie.</h3>
             <p>Zaloguj się do panelu admina aby dodać filmy.</p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
