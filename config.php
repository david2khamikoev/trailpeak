<?php
// =========================================
// Настройки подключения к базе данных (OSPanel)
// =========================================


$db_host = '127.0.1.18';
$db_user = 'root';
$db_pass = '';
$db_name = 'trailpeak';
$db_port = 3306; 


mysqli_report(MYSQLI_REPORT_OFF);

try {
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);
} catch (mysqli_sql_exception $e) {
    $conn = false;
}

if (!$conn) {
    die(
        '<h2>Не удаётся подключиться к базе данных</h2>' .
        '<p>MySQL отклонил подключение. Обычно это значит, что модуль MySQL в OSPanel не запущен ' .
        'или использует другой порт. Проверьте:</p>' .
        '<ol>' .
        '<li>В OSPanel MySQL включён (зелёный индикатор в списке модулей)</li>' .
        '<li>Порт MySQL в OSPanel (Меню -&gt; Настройки -&gt; MySQL) совпадает со значением $db_port в config.php (обычно 3306)</li>' .
        '<li>База данных "trailpeak" действительно создана через phpMyAdmin (Импорт database.sql)</li>' .
        '</ol>' .
        '<p>Техническая ошибка: ' . htmlspecialchars(mysqli_connect_error() ?? 'нет соединения') . '</p>'
    );
}

mysqli_set_charset($conn, 'utf8mb4');
?>
