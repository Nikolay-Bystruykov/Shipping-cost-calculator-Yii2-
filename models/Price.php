<?php

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $tonnage_id
 * @property int $month_id
 * @property int $raw_type_id
 * @property int $price
 * @property Month $month
 * @property Tonnage $tonnage
 * @property Type $type
 */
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

    public function getMonth(): ActiveQuery
    {
        return $this->hasOne(Month::class, ['id' => 'month_id']);
    }

    public function getTonnage(): ActiveQuery
    {
        return $this->hasOne(Tonnage::class, ['id' => 'tonnage_id']);
    }

    public function getType(): ActiveQuery
    {
        return $this->hasOne(Type::class, ['id' => 'type_id']);
    }
}