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
        
        <button class="mobile-toggle" onclick="toggleMenu()">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>

        <nav class="main-nav" id="main-nav">
            <a href="/" class="<?= $_SERVER['REQUEST_URI'] == '/' ? 'active' : '' ?>">Strona Główna</a>
            <a href="/favorites">Ulubione</a> 
            <a href="/categories">Kategorie</a>
            <a href="/search?q=">Wyszukaj</a>
            
            <div class="mobile-only-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/admin">Panel</a>
                    <a href="/admin/logout">Wyloguj</a>
                <?php else: ?>
                    <a href="/admin/login">Zaloguj się</a>
                <?php endif; ?>
            </div>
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
        function toggleMenu() {
            const nav = document.getElementById('main-nav');
            nav.classList.toggle('open');
        }

        window.addEventListener('scroll', function() {
            const header = document.getElementById('main-header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>

    <main>
