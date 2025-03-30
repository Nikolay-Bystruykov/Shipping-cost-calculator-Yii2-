<?php

namespace app\models;

use yii\db\ActiveRecord;

class Price extends ActiveRecord
{
    public static function tableName()
    {
        return 'prices';
    }
    
    public function rules()
    {
        return [
            [['raw_type_id', 'month_id', 'tonnage_id', 'price'], 'required'],
            [['raw_type_id', 'month_id', 'tonnage_id', 'price'], 'integer'],
        ];
    }
}