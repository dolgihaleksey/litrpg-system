<?php
// Используем константы из config.php
// Предполагается, что config.php уже подключен в index.php до вызова этого файла

$conn = null;

try {
    // Используем MySQLi для подключения
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Проверяем соединение
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Устанавливаем кодировку utf8 (важно для кириллицы)
    $conn->set_charset("utf8");

} catch (Exception $e) {
    // Если ошибка, пока просто выведем её (на продакшене так делать не стоит)
    // В будущем здесь можно писать логи
    // error_log($e->getMessage());
}
?>