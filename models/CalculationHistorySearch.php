<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\CalculationHistory;

class CalculationHistorySearch extends CalculationHistory
{
    public function rules()
    {
        return [
            [['id', 'user_id', 'tonnage'], 'integer'],
            [['type', 'month', 'created_at'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = CalculationHistory::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'tonnage' => $this->tonnage,
            'month' => $this->month,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'type', $this->type])
              ->andFilterWhere(['like', 'month', $this->month]);

        return $dataProvider;
    }
}
