<?php
// 1. Подключаем настройки и ядро
require_once 'config.php';
require_once 'core/functions.php';

// Инициализация Системы (сессии)
initSystem();

// 2. ОБРАБОТКА ДЕЙСТВИЙ (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'upgrade_stat') {
        $statName = $_POST['stat'] ?? '';
        
        // Проверяем, есть ли очки и существует ли стат
        if ($_SESSION['hero']['free_points'] > 0 && isset($_SESSION['hero']['stats'][$statName])) {
            $_SESSION['hero']['stats'][$statName]++;
            $_SESSION['hero']['free_points']--;
            addLog("Характеристика $statName увеличена до " . $_SESSION['hero']['stats'][$statName]);
        } else {
            addLog("Ошибка: Недостаточно очков характеристик.");
        }
        
        // Перенаправляем, чтобы сбросить POST (PRG pattern)
        header("Location: index.php?page=character");
        exit;
    }

    if ($action === 'move') {
        $direction = $_POST['direction'] ?? '';
        movePlayer($direction);
        header("Location: index.php?page=map");
        exit;
    }

    if ($action === 'upgrade_skill') {
        $skillKey = $_POST['skill_key'] ?? '';
        $skills = &$_SESSION['skills']; // Ссылка на массив
        $hero = &$_SESSION['hero'];

        if (isset($skills[$skillKey]) && $hero['free_points'] > 0) {
            $skill = &$skills[$skillKey];
            
            // Проверка условий
            $allowed = true;
            if (isset($skill['parent'])) {
                $parentKey = $skill['parent'];
                if ($skills[$parentKey]['level'] < $skill['req_level']) {
                    $allowed = false;
                    addLog("Ошибка: Недостаточный уровень навыка " . $skills[$parentKey]['name']);
                }
            }

            if ($allowed && $skill['level'] < $skill['max_level']) {
                $skill['level']++;
                $hero['free_points']--;
                addLog("Навык изучен: " . $skill['name'] . " (Lv. " . $skill['level'] . ")");
            }
        }
        header("Location: index.php?page=skills");
        exit;
    }
}

// 3. РОУТЕР (GET)
$page = $_GET['page'] ?? 'character';

switch ($page) {
    case 'character':
        $data = [
            'title' => 'Профиль Разработчика',
            'hero' => $_SESSION['hero'] 
        ];
        renderPage('character', $data);
        break;

    case 'skills':
        $data = [
            'title' => 'Дерево Навыков',
            'skills' => $_SESSION['skills'],
            'hero' => $_SESSION['hero']
        ];
        renderPage('skills', $data);
        break;

    case 'inventory':
        $data = [
            'title' => 'Инвентарь',
            'gold' => $_SESSION['gold'],
            'items' => $_SESSION['inventory']
        ];
        renderPage('inventory', $data);
        break;

    case 'quests':
        $data = [
            'title' => 'Журнал заданий',
            'active_quests' => $_SESSION['quests']
        ];
        renderPage('quests', $data);
        break;
        
    case 'map':
        // Проверка доступа
        if (empty($_SESSION['unlocked_features']['map'])) {
            addLog("Ошибка: У вас нет карты.");
            header("Location: index.php?page=character");
            exit;
        }

        $data = [
            'title' => 'Карта мира',
            'location' => $_SESSION['location']['title'],
            'description' => $_SESSION['location']['description']
        ];
        renderPage('map', $data);
        break;

    case 'logs':
        $data = [
            'title' => 'Системный журнал',
            'logs' => $_SESSION['logs'] // Берем из сессии!
        ];
        renderPage('logs', $data);
        break;

    default:
        header("HTTP/1.0 404 Not Found");
        $data = ['title' => 'Страница не найдена'];
        renderPage('404', $data);
        break;
}
?>