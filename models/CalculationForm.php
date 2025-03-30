<?php

namespace app\models;

use Yii;
use yii\base\Model;

class CalculationForm extends Model
{
    public $month;

    public $tonnage;

    public $type;

    public $price;

    private $validValues;

    public function __construct($config = [])
    {
        $this->validValues = Yii::$app->params['lists'];
        parent::__construct($config);
    }

    public function attributeLabels(): array
    {
        return [
            'month' => 'Месяц',
            'tonnage' => 'Тоннаж',
            'type' => 'Тип сырья',
        ];
    }

    public function rules(): array
    {
        return [
            [
                [
                    'month',
                    'tonnage',
                    'type',
                ],
                'required',
                'message' => 'Необходимо выбрать значение поля {attribute}',
            ],
            [['month', 'type', 'tonnage'], 'validateDropdownField'],
        ];
    }

    public function validateDropdownField($attribute, $params)
    {
        $validValues = [
            'month' => $this->validValues['months'],
            'type' => $this->validValues['raw_types'],
            'tonnage' => $this->validValues['tonnages'],
        ];

        if (!in_array($this->$attribute, $validValues[$attribute])) {
            $this->addError($attribute, 'Выбранное значение недопустимо.');
        }
    }
}