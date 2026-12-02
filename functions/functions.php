<?php

/** Создание соединения до базы данных */
function connect(): mysqli {
    $cfg = require __DIR__ . "/../config.php";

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
        )',
        'create table if not exists cities(
            id int not null auto_increment primary key,
            city varchar(200) not null,
            countryid int not null,
            unique key ucity(city, countryid),
            foreign key (countryid) references countries(id) on delete cascade
        )',
        'create table if not exists hotels(
            id int not null auto_increment primary key,
            hotel varchar(200) not null,
            cityid int not null,
            countryid int not null,
            starts int,
            cost int,
            info varchar(200),
            foreign key (cityid) references cities(id) on delete cascade,
            foreign key (countryid) references countries(id) on delete cascade
        )'
    ];

    foreach ($statements as $i => $sql) {
        if (!$db->query($sql)) {
            exit('Ошибка при выполнении миграции №' . ($i + 1));
        }
    }
} 