<?php 

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\CalculationHistory;
use app\models\CalculationHistorySearch;
use yii\filters\AccessControl;

class HistoryController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionHistory()
    {
        $searchModel = new CalculationHistorySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('history', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = CalculationHistory::findOne($id);
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->user->can('admin')) {
            $model = CalculationHistory::findOne($id);
            if ($model) {
                $model->delete();
            }
        }
        return $this->redirect(['history']);
    }
}
