<?php

/** Создание соединения до базы данных */
function connect(): mysqli {
    $cfg = require __DIR__ . "/../config.php";

    echo "Travel Docker\n";

    $mysqli = @new mysqli($cfg["host"], $cfg["user"], $cfg["pass"], $cfg["db"]);

    if ($mysqli -> connect_error) {
        echo 'Произошла ошибка подключения к БД';
        exit(1);
    }

    return $mysqli;
}

/** Миграции */
function createTables(mysqli $db) {
    $statements = [
        'create table if not exists countries (
            id int not null auto_increment primary key,
            country varchar(200) unique
        )'
    ];

    foreach ($statements as $i => $sql) {
        if (!$db->query($sql)) {
            exit('Ошибка при выполнении миграции №' . ($i + 1));
        }
    }
} 