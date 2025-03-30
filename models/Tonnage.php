<?php

namespace app\models;

use yii\db\ActiveRecord;

class Tonnage extends ActiveRecord
{
    public static function tableName()
    {
        return 'tonnages';
    }
    
    public function rules()
    {
        return [
            [['value'], 'required', 'message' => 'Строка тоннажа не может быть пустой.'],
            [['value'], 'number', 'message' => 'Тоннаж должен быть числом.'],
        ];
    }
}