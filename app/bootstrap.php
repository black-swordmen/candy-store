<?php


// Автозагрузка классов
require_once __DIR__ . '/../vendor/autoload.php';

// Загрузка конфигурации
$config = new \App\Config\AppConfig(__DIR__ . '/../config.php');

// Инициализация сервисов
$dataProvider = new \App\Services\JsonDataProvider($config->get('data.file'));
$modelRepository = new \App\Repositories\ModelRepository($dataProvider);
$viewRenderer = new \App\Views\ViewRenderer(__DIR__ . '/../' . $config->get('templates.path'));

return [
    'config' => $config,
    'dataProvider' => $dataProvider,
    'modelRepository' => $modelRepository,
    'viewRenderer' => $viewRenderer
];
