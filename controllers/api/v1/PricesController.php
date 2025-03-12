<?php

namespace app\controllers\api\v1;

use Yii;
use Throwable;

class PricesController extends \yii\web\Controller
{
    public $enableCsrfValidation = false;

    public function behaviors(): array
    {
        return [
            'class' => \app\components\filters\TokenAuthMiddleware::class,
            'verbFilter' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'index' => ['GET'],
                ],
            ],
        ];
    }

    public function actionIndex(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $type = Yii::$app->request->get('type');
        $tonnage = Yii::$app->request->get('tonnage');
        $month = Yii::$app->request->get('month');
        $prices = Yii::$app->params['prices'];
        $priceList = $prices[$type];
        
        try {
            $price = $prices[$type][$month][$tonnage];
        }
        catch (Throwable $e) {
            return ['massage' => 'Стоимость для выбранных параметров отсутствует'];
        }

        return [
            'price' => $price,
            'price_list' => [
                $type => $priceList
            ]
        ];
       
    }
}