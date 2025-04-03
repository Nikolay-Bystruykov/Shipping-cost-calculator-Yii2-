<?php 

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class CalculationHistory extends ActiveRecord
{
    public static function tableName()
    {
        return 'calculation_history';
    }

    public function rules()
    {
        return [
            [['user_id', 'type', 'tonnage', 'month', 'result', 'created_at'], 'required'],
        ];
    }
}
