<?php

namespace App\Config;

class AppConfig
{
    private array $config = [];

    public function __construct(string $configFile = null)
    {
        if ($configFile && file_exists($configFile)) {
            $this->config = require $configFile;
        } else {
            $this->config = [
                'data' => [
                    'file' => 'data/models.json'
                ],
                'templates' => [
                    'path' => 'resources/views'
                ],
                'models' => [
                    'limit' => 5
                ]
            ];
        }
    }

    public function get(string $key): mixed
    {
        $keys = explode('.', $key);
        $value = $this->config;

        foreach ($keys as $k) {
            if (isset($value[$k])) {
                $value = $value[$k];
            } else {
                return null;
            }
        }

        return $value;
    }
}
