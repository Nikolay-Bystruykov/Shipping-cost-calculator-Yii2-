<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $value
 * @property string $created_at
 * @property string $updated_at
 */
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