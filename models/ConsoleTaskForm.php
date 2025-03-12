<?php

namespace app\models;

use yii\base\Model;

class ConsoleTaskForm extends Model
{
    public $month;
    public $type;
    public $tonnage;

    // Список допустимых месяцев
    private const VALID_MONTHS = ['январь', 'февраль', 'март', 'апрель', 'май', 'июнь', 'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь'];

    // Список допустимых типов сырья
    private const VALID_TYPES = ['жмых', 'соя', 'шрот'];

    public function rules(): array
    {
        return [
            [['month', 'type', 'tonnage'], 'required', 'message' => 'Необходимо указать {attribute}.'],

            [
                'month',
                'in',
                'range' => self::VALID_MONTHS,
                'message' => 'Неверно указан месяц. Допустимые значения: ' . implode(', ', self::VALID_MONTHS) . '.',
                'when' => function ($model) {
                    $model->month = $this->normalizeMonth($model->month);
                    return true;
                },
            ],

            [
                'type',
                'in',
                'range' => self::VALID_TYPES,
                'message' => 'Неверно указан тип сырья. Допустимые значения: ' . implode(', ', self::VALID_TYPES) . '.',
            ],

            ['tonnage', 'integer', 'min' => 1, 'tooSmall' => 'Тоннаж должен быть положительным числом.'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'month' => 'Месяц',
            'type' => 'Тип сырья',
            'tonnage' => 'Тоннаж',
        ];
    }

    private function normalizeMonth(string $month): string
    {
        return mb_strtolower(mb_substr($month, 0, 1)) . mb_substr($month, 1);
    }
}