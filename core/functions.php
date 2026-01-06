<?php
/**
 * Запуск сессии и инициализация данных, если их нет
 */
function initSystem() {
    session_start();

    // Если героя нет в сессии, создаем его (новая игра)
    if (!isset($_SESSION['hero'])) {
        $_SESSION['hero'] = [
            'name' => 'Алекс',
            'level' => 1,
            'exp' => 0,
            'exp_next' => 100,
            'free_points' => 5,
            'stats' => [
                'Сила' => 10,
                'Ловкость' => 5,
                'Интеллект' => 3,
                'Выносливость' => 8
            ]
        ];
        
        // Добавим стартовый лог
        $_SESSION['logs'] = [];
        addLog("Добро пожаловать в Систему, Игрок.");
        addLog("Ваши показатели инициализированы.");
    }

    // Инициализация других структур, если нужно
    if (!isset($_SESSION['gold'])) $_SESSION['gold'] = 0;

    // Инвентарь
    if (!isset($_SESSION['inventory'])) {
        $_SESSION['inventory'] = [
            ['name' => 'Ржавый меч', 'type' => 'weapon', 'rarity' => 'common'],
            ['name' => 'Зелье здоровья', 'type' => 'potion', 'rarity' => 'common'],
            ['name' => 'Крысиный хвост', 'type' => 'junk', 'rarity' => 'junk'],
        ];
    }

    // Квесты
    if (!isset($_SESSION['quests'])) {
        $_SESSION['quests'] = [
            ['title' => 'Первые шаги', 'desc' => 'Поговорить со старейшиной.', 'status' => 'active'],
            ['title' => 'Крысиная напасть', 'desc' => 'Убить 5 крыс в подвале.', 'progress' => '2/5', 'status' => 'active']
        ];
    }

    // Локация
    if (!isset($_SESSION['location'])) {
        $_SESSION['location'] = [
            'key' => 'town_square',
            'title' => 'Деревня Новичков',
            'description' => 'Тихое место, где пахнет свежим хлебом и навозом.'
        ];
    }

    // Открытые функции
    if (!isset($_SESSION['unlocked_features'])) {
        $_SESSION['unlocked_features'] = [
            'map' => false // Карта изначально закрыта
        ];
    }
}

/**
 * Добавить запись в лог
 */
function addLog($message) {
    $time = date('H:i:s');
    // Добавляем в начало массива
    array_unshift($_SESSION['logs'], "[$time] $message");
    
    // Храним только последние 50 записей
    if (count($_SESSION['logs']) > 50) {
        array_pop($_SESSION['logs']);
    }
}

/**
 * Перемещение игрока
 */
function movePlayer($direction) {
    $currentKey = $_SESSION['location']['key'];
    
    // Карта связей (откуда -> [куда (direction => destination_key)])
    $map = [
        'town_square' => [
            'north' => 'forest_edge',
            'south' => 'city_gates',
            'west' => 'river_bank',
            'east' => 'mountains'
        ],
        'forest_edge' => [
            'south' => 'town_square',
            'north' => 'deep_forest'
        ],
        'deep_forest' => [
            'south' => 'forest_edge'
        ],
        'city_gates' => [
            'north' => 'town_square'
        ],
        'river_bank' => [
            'east' => 'town_square'
        ],
        'mountains' => [
            'west' => 'town_square'
        ]
    ];
    
    // Описания локаций
    $locations = [
        'town_square' => ['title' => 'Деревня Новичков', 'desc' => 'Тихое место, где пахнет свежим хлебом и навозом.'],
        'forest_edge' => ['title' => 'Опушка леса', 'desc' => 'Светлая опушка, птички поют, но в кустах кто-то шуршит.'],
        'deep_forest' => ['title' => 'Чаща леса', 'desc' => 'Темно, страшно и пахнет волками.'],
        'city_gates' => ['title' => 'Городские ворота', 'desc' => 'Стражники лениво играют в кости.'],
        'river_bank' => ['title' => 'Берег реки', 'desc' => 'Вода холодная, течение быстрое.'],
        'mountains' => ['title' => 'Предгорья', 'desc' => 'Каменистая тропа, ведущая вверх.']
    ];

    if (isset($map[$currentKey][$direction])) {
        $newKey = $map[$currentKey][$direction];
        $_SESSION['location'] = [
            'key' => $newKey,
            'title' => $locations[$newKey]['title'],
            'description' => $locations[$newKey]['description']
        ];
        addLog("Вы переместились на: " . $locations[$newKey]['title']);
        return true;
    } else {
        addLog("Туда нельзя пройти.");
        return false;
    }
}

/**
 * Функция для отрисовки страницы
 * ... (старый код)
 */
function renderPage($viewName, $data = [], $layout = 'layout') {
    extract($data);
    ob_start();
    $viewPath = "views/$viewName.php";
    if (file_exists($viewPath)) {
        require $viewPath;
    } else {
        echo "Ошибка: Вид $viewPath не найден!";
    }
    $content = ob_get_clean();
    require "templates/$layout.php";
}
?>