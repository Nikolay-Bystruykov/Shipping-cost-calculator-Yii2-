<?php

namespace app\models;

use app\contracts\CalculatorRepositoryInterface;

class FileCalculationRepository implements CalculatorRepositoryInterface
{
    private array $listsConfig;

    private array $pricesConfig;

    public function __construct()
    {
        $this->listsConfig = require __DIR__ . '/../config/lists.php';
        $this->pricesConfig = require __DIR__ . '/../config/prices.php';
    }

    public function getMonths(): array
    {
        return $this->listsConfig['months'];
    }

    public function getTonnages(): array
    {
        return $this->listsConfig['tonnages'];
    }

    public function getTypes(): array
    {
        return $this->listsConfig['raw_types'];
    }

    public function isPriceExists(string $month, int $tonnage, string $type): bool
    {
        return isset($this->pricesConfig[$type][$month][$tonnage]);
    }

    public function getPrice(string $month, int $tonnage, string $type): int
    {
        return $this->pricesConfig[$type][$month][$tonnage];
    }

    public function getPriceListByType(string $type): array
    {
        return $this->pricesConfig[$type];
    }

    public function getMonthListByType(string $type): array
    {
        return array_keys($this->pricesConfig[$type]);
    }

    public function getTonnageListByMonthAndType(string $month, string $type): array
    {
        return array_keys($this->pricesConfig[$type][$month]);
    }

    public function getPriceListByMonthAndType(string $type, string $month): array
    {
        return $this->pricesConfig[$type][$month];
    }
}