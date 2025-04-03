<?php

namespace app\models;

use app\contracts\CalculatorRepositoryInterface;

class DbCalculationRepository implements CalculatorRepositoryInterface
{
    public function getMonths(): array
    {
        return array_map(
            function (Month $month) {
                return $month->name;
            },
            Month::find()->all()
        );
    }

    public function getTonnages(): array
    {
        return array_map(
            function (Tonnage $tonnage) {
                return $tonnage->value;
            },
            Tonnage::find()->all()
        );
    }

    public function getTypes(): array
    {
        return array_map(
            function (Type $type) {
                return $type->name;
            },
            Type::find()->all()
        );
    }

    public function getPrice(string $month, int $tonnage, string $type): int
    {
        return Price::findOne([
            'month_id' => Month::findOne(['name' => $month])->id,
            'tonnage_id' => Tonnage::findOne(['value' => $tonnage])->id,
            'raw_type_id' => Type::findOne(['name' => $type])->id,
        ])->price;
    }

    public function isPriceExists(string $month, int $tonnage, string $type): bool
    {
        return Price::findOne([
            'month_id' => Month::findOne(['name' => $month])->id,
            'tonnage_id' => Tonnage::findOne(['value' => $tonnage])->id,
            'raw_type_id' => Type::findOne(['name' => $type])->id,
        ]) !== null;
    }

    public function getPriceListByType(string $type): array
    {
        $prices = Price::findAll(['raw_type_id' => Type::findOne(['name' => $type])->id]);
        $items = [];

        foreach ($prices as $item) {
            $items[$item->month->name][$item->tonnage->value] = $item->price;
        }

        return $items;
    }

    public function getMonthListByType(string $type): array
    {
        return array_unique(array_map(
            function (Price $price) {
                return $price->month->name;
            },
            Price::findAll(['raw_type_id' => Type::findOne(['name' => $type])->id])
        ));
    }

    public function getTonnageListByMonthAndType(string $month, string $type): array
    {
        return array_map(
            function (Price $price) {
                return $price->tonnage->value;
            },
            Price::findAll([
                'raw_type_id' => Type::findOne(['name' => $type])->id,
                'month_id' => Month::findOne(['name' => $month])->id
            ])
        );
    }

    public function getPriceListByMonthAndType(string $type, string $month): array
    {
        $prices = Price::findAll([
            'raw_type_id' => Type::findOne(['name' => $type])->id,
            'month_id' => Month::findOne(['name' => $month])->id
        ]);
        $items = [];

        foreach ($prices as $item) {
            $items[$item->tonnage->value] = $item->price;
        }

        return $items;
    }
}