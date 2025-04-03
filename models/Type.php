<?php

namespace app\models;

use yii\db\ActiveRecord;


/**
 * @property int $id
 * @property string $name
 * @property string $created_at
 * @property string $updated_at
 */
class Type extends ActiveRecord
{
    public static function tableName()
    {
        return 'raw_types';
    }
    
    public function rules()
    {
        return [
            [['name'], 'required', 'message' => 'Тип сырья не может быть пустой.'],
            [['name'], 'string', 'max' => 255, 'message' => 'кол-во букв в слове не должно превышать 255'],
        ];
    }
}