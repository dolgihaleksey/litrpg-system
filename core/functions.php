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
            'class' => 'Программист', // Новый класс
            'level' => 1,
            'exp' => 0,
            'exp_next' => 100,
            'free_points' => 5,
            'stats' => [
                'Интеллект' => 10,  // Основной стат
                'Выносливость' => 5, // Сидеть за компом
                'Ловкость' => 5,     // Печатать быстро
                'Харизма' => 3,      // Общение с менеджерами
                'Удача' => 3         // Деплой в пятницу
            ]
        ];
        
        // Добавим стартовый лог
        $_SESSION['logs'] = [];
        addLog("Инициализация Системы... Пользователь идентифицирован.");
        addLog("Класс: Программист. Добро пожаловать в Реальность v2.0.");
    }

    // Инициализация других структур, если нужно
    if (!isset($_SESSION['gold'])) $_SESSION['gold'] = 100; // Немного денег на кофе

    // Инвентарь
    if (!isset($_SESSION['inventory'])) {
        $_SESSION['inventory'] = [
            ['name' => 'Старый ноутбук', 'type' => 'device', 'rarity' => 'common'],
            ['name' => 'Энергетик', 'type' => 'consumable', 'rarity' => 'common'],
            ['name' => 'Флешка на 8Гб', 'type' => 'junk', 'rarity' => 'junk'],
        ];
    }

    // Навыки (Новая структура)
    if (!isset($_SESSION['skills'])) {
        $_SESSION['skills'] = [
            'coding' => [
                'name' => 'Кодинг',
                'level' => 1,
                'max_level' => 10,
                'desc' => 'Способность писать код, который иногда работает.',
                'children' => ['php', 'js']
            ],
            'php' => [
                'name' => 'PHP Mastery',
                'level' => 0,
                'max_level' => 5,
                'desc' => 'Владение серверной магией.',
                'parent' => 'coding',
                'req_level' => 2 // Требуется уровень родителя
            ],
            'js' => [
                'name' => 'JS Chaos',
                'level' => 0,
                'max_level' => 5,
                'desc' => 'Укрощение асинхронного зверя.',
                'parent' => 'coding',
                'req_level' => 2
            ],
            'debug' => [
                'name' => 'Дебаггинг',
                'level' => 0,
                'max_level' => 10,
                'desc' => 'Поиск причин, почему ничего не работает.',
                'children' => []
            ],
            'sleep_deprivation' => [
                'name' => 'Сопротивление сну',
                'level' => 1,
                'max_level' => 5,
                'desc' => 'Возможность работать до 3 утра без потери рассудка.',
                'children' => []
            ]
        ];
    }

    // Квесты
    if (!isset($_SESSION['quests'])) {
        $_SESSION['quests'] = [
            ['title' => 'Hello World', 'desc' => 'Написать первый скрипт и не сломать прод.', 'status' => 'active'],
            ['title' => 'Поиск кофе', 'desc' => 'Найти источник кофеина в радиусе 100 метров.', 'progress' => '0/1', 'status' => 'active']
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
            'key' => 'home',
            'title' => 'Дом, милый дом',
            'description' => 'Ваша уютная берлога. Здесь есть кровать и компьютер.'
        ];
    }

    // Открытые функции
    if (!isset($_SESSION['unlocked_features'])) {
        $_SESSION['unlocked_features'] = [
            'map' => true // Карту открываем сразу, мы же знаем где живем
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
        'home' => [
            'east' => 'street',
        ],
        'street' => [
            'west' => 'home',
            'north' => 'office_building',
            'south' => 'shop'
        ],
        'shop' => [
            'north' => 'street'
        ],
        'office_building' => [
            'south' => 'street',
            'up' => 'office_floor' // Лифт?
        ],
        'office_floor' => [
            'down' => 'office_building',
            'north' => 'boss_office',
            'east' => 'kitchen',
            'west' => 'workplace'
        ],
        'workplace' => [
            'east' => 'office_floor'
        ],
        'kitchen' => [
            'west' => 'office_floor'
        ],
        'boss_office' => [
            'south' => 'office_floor'
        ]
    ];
    
    // Описания локаций
    $locations = [
        'home' => ['title' => 'Дом', 'desc' => 'Безопасная зона. Wi-Fi стабильный.'],
        'street' => ['title' => 'Улица', 'desc' => 'Шумно, людно. Солнце слепит глаза.'],
        'shop' => ['title' => 'Магазин 24/7', 'desc' => 'Источник энергетиков и чипсов.'],
        'office_building' => ['title' => 'Бизнес-центр', 'desc' => 'Стеклянная башня, полная офисного планктона.'],
        'office_floor' => ['title' => 'Офис (Этаж 7)', 'desc' => 'Опенспейс. Шум клавиатур и запах кофе.'],
        'workplace' => ['title' => 'Рабочее место', 'desc' => 'Два монитора, удобное кресло. Святилище.'],
        'kitchen' => ['title' => 'Кухня', 'desc' => 'Место сплетен и бесплатного печенья.'],
        'boss_office' => ['title' => 'Кабинет Босса', 'desc' => 'Здесь пахнет дорогим парфюмом и страхом увольнения.']
    ];

    if (isset($map[$currentKey][$direction])) {
        $newKey = $map[$currentKey][$direction];
        $_SESSION['location'] = [
            'key' => $newKey,
            'title' => $locations[$newKey]['title'],
            'description' => $locations[$newKey]['description']
        ];
        addLog("Вы перешли в: " . $locations[$newKey]['title']);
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