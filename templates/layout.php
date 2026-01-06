<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- $title прилетает из функции renderPage -->
    <title><?= $title ?? 'Без названия' ?> | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- Шапка сайта (общая для всех) -->
    <header>
        <nav>
            <a href="index.php?page=character">👤 Герой</a>
            <a href="index.php?page=skills">🧠 Навыки</a>
            <a href="index.php?page=inventory">🎒 Инвентарь</a>
            <a href="index.php?page=quests">📜 Задания</a>
            
            <?php if (!empty($_SESSION['unlocked_features']['map'])): ?>
                <a href="index.php?page=map">🗺️ Карта</a>
            <?php else: ?>
                <span class="nav-locked">🗺️ Карта</span>
            <?php endif; ?>
            
            <a href="index.php?page=logs">💬 Лог</a>
        </nav>
    </header>

    <!-- Основной контейнер -->
    <div class="container">
        <!-- Сюда подставляется уникальный контент страницы -->
        <?= $content ?>
    </div>

    <!-- Подвал (общий для всех) -->
    <footer>
        <div class="footer-content">
            &copy; <?= date('Y') ?> <?= SITE_NAME ?>. Версия <?= SITE_VERSION ?>
            <div class="system-controls">
                 <a href="reset.php" class="reset-btn" onclick="return confirm('Вы уверены? Это сотрет всю текущую личность и вернет вас в начало.');">🔴 Сброс Памяти</a>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>