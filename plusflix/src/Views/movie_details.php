<?php include __DIR__ . '/layout/header.php'; ?>

<div class="movie-banner">
    <!-- Using poster as banner background for now, ideally would be a banner_url -->
    <img src="<?= htmlspecialchars($movie['poster_url'] ?? '/assets/img/placeholder.jpg') ?>" class="banner-bg" alt="Banner">
    
    <div class="banner-content">
        <div class="container">
            <h1 class="banner-title"><?= htmlspecialchars($movie['title']) ?></h1>
            <div class="banner-meta">
                <span class="star">★ 8.0</span>
                <span>•</span>
                <span><?= $movie['release_year'] ?></span>
                <span>•</span>
                <span>
                    <?php 
                    $catNames = array_map(function($c){ return $c['name']; }, $categories);
                    echo implode(', ', $catNames);
                    ?>
                </span>
            </div>
            <p style="max-width: 600px; font-size:1.1rem; color:#ccc; margin-bottom:30px;">
                <?= htmlspecialchars($movie['description']) ?>
            </p>
            
            <div style="display:flex; gap:15px;">
                <button class="btn-primary" onclick="toggleFavorite(<?= $movie['id'] ?>)">Dodaj do ulubionych</button>
                <button class="btn-primary" style="background:#333; color:white;">Oceń film</button>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    
    <div style="text-align:center; margin-bottom: 60px;">
        <h2 style="font-size: 2.5rem; margin-bottom: 40px;">Film dostępny na platformach</h2>
        
        <?php if(empty($streamings)): ?>
            <p>Brak informacji o dostępności.</p>
        <?php else: ?>
            <div style="display:flex; justify-content:center; gap: 40px; flex-wrap:wrap;">
            <?php foreach ($streamings as $st): ?>
                <div style="text-align:center;">
                    <h3 style="font-size: 3rem; color:red; margin-bottom:20px; text-transform:uppercase; font-weight:900;">
                        <?= htmlspecialchars($st['name']) ?>
                    </h3>
                    <!-- Assuming name works as logo replacement for now as per image style -->
                    <a href="<?= htmlspecialchars($st['url_to_watch']) ?>" target="_blank" class="btn-primary" style="padding: 10px 40px;">Sprawdź</a>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div style="max-width: 600px; margin: 0 auto; border-top: 1px solid #222; padding-top:40px;">
        <h3 style="text-align:center; margin-bottom:20px;">Dodaj komentarz / Oceń</h3>
        <form action="/movie/rate" method="POST">
             <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">
             <div style="margin-bottom:20px; display:flex; justify-content:center; gap:10px; font-size:2rem; cursor:pointer;">
                 <!-- Star rating placeholder -->
                 ★★★★★
             </div>
             <input type="text" placeholder="Napisz coś o filmie..." style="background:#111; border:1px solid #333; margin-bottom:20px;">
             <button type="submit" class="btn-primary" style="width:100%;">Wyślij</button>
        </form>
    </div>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
