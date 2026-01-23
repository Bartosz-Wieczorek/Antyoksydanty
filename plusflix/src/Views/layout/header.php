<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieFind</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header id="main-header">
        <a href="/" class="logo">MovieFind</a>
        
        <nav class="main-nav">
            <a href="/" class="<?= $_SERVER['REQUEST_URI'] == '/' ? 'active' : '' ?>">Strona Główna</a>
            <!-- Favorites functionality is JS based for now, so maybe a link to a JS trigger or separate page -->
            <a href="#" onclick="showFavorites(event)">Ulubione</a> 
            <a href="/categories">Kategorie</a>
            <a href="/search?q=">Wyszukaj</a>
        </nav>

        <div class="user-actions">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/admin" style="font-weight:bold;">Panel</a>
                <a href="/admin/logout" class="btn-primary">Wyloguj</a>
            <?php else: ?>
                <a href="/admin/login" class="btn-primary">Zaloguj się</a>
            <?php endif; ?>
        </div>
    </header>
    
    <!-- Simple JS to handle header transparency -->
    <script>
        window.addEventListener('scroll', function() {
            const header = document.getElementById('main-header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        function showFavorites(e) {
            e.preventDefault();
            alert('Funkcja "Ulubione" otworzy modal w przyszłości.');
        }
    </script>

    <main>
