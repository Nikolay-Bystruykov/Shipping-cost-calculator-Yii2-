<?php

namespace app\models;

use yii\db\ActiveRecord;

class Month extends ActiveRecord
{
    public static function tableName()
    {
        return 'months';
    }
    
    public function rules()
    {
        return [
            [['name'], 'required', 'message' => 'Строка месяца не может быть пустой.'],
            [['name'], 'string', 'max' => 255, 'message' => 'кол-во букв в слове не должно превышать 255'],
        ];
    }
}