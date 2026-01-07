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

    // --- НОВАЯ ЛОГИКА ДЛЯ КВЕСТОВ (TRACKER) ---

    if ($action === 'add_quest') {
        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['desc'] ?? '');
        $reward = intval($_POST['reward'] ?? 10);

        if (!empty($title)) {
            $_SESSION['quests'][] = [
                'title' => $title,
                'desc' => $desc,
                'reward' => $reward,
                'status' => 'active'
            ];
            addLog("Новая задача поставлена: $title");
        }
        header("Location: index.php?page=quests");
        exit;
    }

    if ($action === 'complete_quest') {
        $questIndex = intval($_POST['quest_index'] ?? -1);

        if (isset($_SESSION['quests'][$questIndex])) {
            $quest = $_SESSION['quests'][$questIndex];
            $reward = $quest['reward'] ?? 10;
            
            // Награда
            $_SESSION['hero']['exp'] += $reward;
            addLog("Задача выполнена: " . $quest['title'] . " (+$reward XP)");

            // Level Up Check
            if ($_SESSION['hero']['exp'] >= $_SESSION['hero']['exp_next']) {
                $_SESSION['hero']['level']++;
                $_SESSION['hero']['exp'] -= $_SESSION['hero']['exp_next'];
                $_SESSION['hero']['exp_next'] = intval($_SESSION['hero']['exp_next'] * 1.5);
                $_SESSION['hero']['free_points'] += 2; // +2 очка за уровень
                addLog("УРОВЕНЬ ПОВЫШЕН! Теперь вы уровень " . $_SESSION['hero']['level']);
            }

            // Удаляем квест (или помечаем как выполненный)
            // Для трекера лучше удалять или переносить в архив. Пока удалим.
            unset($_SESSION['quests'][$questIndex]);
            $_SESSION['quests'] = array_values($_SESSION['quests']); // Reindex
        }
        header("Location: index.php?page=quests");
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