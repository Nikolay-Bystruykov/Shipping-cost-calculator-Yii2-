<?php

namespace app\contracts;

interface CalculatorRepositoryInterface
{
    function getMonths(): array;

    function getTonnages(): array;

    function getTypes(): array;

    function getPrice(string $month, int $tonnage, string $type): int;

    function isPriceExists(string $month, int $tonnage, string $type): bool;

    function getPriceListByType(string $type): array;

    function getMonthListByType(string $type): array;

    function getTonnageListByMonthAndType(string $month, string $type): array;

    function getPriceListByMonthAndType(string $type, string $month): array;
}