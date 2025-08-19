<?php

namespace App\Repositories;

use App\Interfaces\DataProviderInterface;
use App\Models\Model;

class ModelRepository
{
    private DataProviderInterface $dataProvider;

    public function __construct(DataProviderInterface $dataProvider)
    {
        $this->dataProvider = $dataProvider;
    }

    public function getModels(int $limit): array
    {
        $rawData = $this->dataProvider->fetchAll();
        $models = [];

        foreach (array_slice($rawData, 0, $limit) as $data) {
            $models[] = new Model($data);
        }

        return $models;
    }
}
