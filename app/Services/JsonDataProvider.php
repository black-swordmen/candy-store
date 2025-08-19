<?php

namespace App\Services;

use App\Interfaces\DataProviderInterface;

class JsonDataProvider implements DataProviderInterface
{
    private string $dataFile;

    public function __construct(string $dataFile)
    {
        $this->dataFile = $dataFile;
    }

    public function fetchAll(): array
    {
        $fullPath = __DIR__ . '/../../' . $this->dataFile;
        
        if (!file_exists($fullPath)) {
            return [];
        }

        $jsonData = file_get_contents($fullPath);
        $data = json_decode($jsonData, true);

        return is_array($data) ? $data : [];
    }
}
