<?php

namespace app\models;

use yii\db\Query;

class CalculationRepositoryBD
{
    public function getMonths(): array
    {
        return (new Query())
            ->select(['id', 'name'])
            ->from('months')
            ->all();
    }

    public function getTonnages(): array
    {
        return (new Query())
            ->select(['id', 'value'])
            ->from('tonnages')
            ->all();
    }

    public function getTypes(): array
    {
        return (new Query())
            ->select(['id', 'name'])
            ->from('raw_types')
            ->all();
    }

    public function isPriceExists(string $month, int $tonnage, string $type): bool
    {
        return (new Query())
            ->from('prices')
            ->leftJoin('months', 'months.id = prices.month_id')
            ->leftJoin('tonnages', 'tonnages.id = prices.tonnage_id')
            ->leftJoin('raw_types', 'raw_types.id = prices.raw_type_id')
            ->where([
                'months.name' => $month,
                'raw_types.name' => $type,
                'tonnages.value' => $tonnage,
            ])
            ->exists();
    }

    public function getPrice(string $month, int $tonnage, string $type): int
    {
        return (new Query())
            ->select('prices.price')
            ->from('prices')
            ->leftJoin('months', 'months.id = prices.month_id')
            ->leftJoin('tonnages', 'tonnages.id = prices.tonnage_id')
            ->leftJoin('raw_types', 'raw_types.id = prices.raw_type_id')
            ->where([
                'months.name' => $month,
                'raw_types.name' => $type,
                'tonnages.value' => $tonnage,
            ])
            ->scalar();
    }

    public function getPriceListByRawType(string $type): array
    {
        return (new Query())
            ->select([
                'prices.tonnage_id',
                'months.name as month_name',
                'raw_types.name as raw_type_name',
                'tonnages.value as tonnage_value',
                'prices.price'
            ])
            ->from('prices')
            ->leftJoin('months', 'months.id = prices.month_id')
            ->leftJoin('tonnages', 'tonnages.id = prices.tonnage_id')
            ->leftJoin('raw_types', 'raw_types.id = prices.raw_type_id')
            ->where(['raw_types.name' => $type])
            ->all();
    }
}

