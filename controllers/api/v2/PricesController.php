<?php

namespace app\controllers\api\v2;

use Yii;
use app\models\Price;
use app\models\Tonnage;
use app\models\Month;
use app\models\Type;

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
                    'create' => ['POST'],
                    'update' => ['PATCH'],
                    'delete' => ['DELETE'],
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

        $priceOne = (new \yii\db\Query())
            ->select('prices.price')
            ->from('prices')
            ->leftJoin('months', 'months.id = prices.month_id')
            ->leftJoin('tonnages', 'tonnages.id = prices.tonnage_id')
            ->leftJoin('raw_types', 'raw_types.id = prices.raw_type_id')
            ->where([
                'months.name' => $month,
                'raw_types.name' => $type,
                'tonnages.value' => $tonnage,
            ])
            ->scalar();

        $prices = (new \yii\db\Query())
            ->select([
                'prices.tonnage_id',
                'months.name as month_name',
                'raw_types.name as raw_type_name',
                'tonnages.value as tonnage_value',
                'prices.price'
            ])
            ->from('prices')
            ->leftJoin('months', 'months.id = prices.month_id')
            ->leftJoin('tonnages', 'tonnages.id = prices.tonnage_id')
            ->leftJoin('raw_types', 'raw_types.id = prices.raw_type_id')
            ->where(['raw_types.name' => $type])
            ->all();
        
        if ($priceOne === false) {
        return [
            'message' => 'Стоимость для выбранных параметров отсутствует.',
        ];
        }
        
        $priceList = [];
        foreach ($prices as $price) {
            $tonnageValue = $price['tonnage_value'];
            $monthName = $price['month_name'];
            $rawTypeName = $price['raw_type_name'];
            $priceValue = $price['price'];
            
            $priceList[$rawTypeName][$monthName][$tonnageValue] = $priceValue;
        }

        $result = [
            'price' => $priceOne,
            'priseList' => $priceList,
        ];

        return $result;

    }

    public function actionCreate(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $type = Yii::$app->request->post('type');
        $month = Yii::$app->request->post('month');
        $tonnage = Yii::$app->request->post('tonnage');
        $price = Yii::$app->request->post('price');


        if (empty($type) || empty($month) || empty($tonnage) || empty($price)) {
            return [
                'status' => 'ошибка',
                'message' => 'Не все данные переданы.',
            ];
        }
    
        $rawType = Type::find()->where(['name' => $type])->one();
        $monthModel = Month::find()->where(['name' => $month])->one();
        $tonnageModel = Tonnage::find()->where(['value' => $tonnage])->one();
    
        if (!$rawType || !$monthModel || !$tonnageModel) {
            return [
                'status' => 'ошибка',
                'message' => 'Некорректные данные для типа сырья, месяца или тоннажа.',
            ];
        }
    
        $priceModel = new Price();
        $priceModel->raw_type_id = $rawType->id;
        $priceModel->month_id = $monthModel->id;
        $priceModel->tonnage_id = $tonnageModel->id;
        $priceModel->price = $price;
    
        if ($priceModel->save()) {
            return [
                'status' => 'успешно',
                'message' => 'Цена успешно добавлена.',
            ];
        } else {
            return [
                'status' => 'ошибка',
                'message' => 'Не удалось добавить цену.',
                'errors' => $priceModel->errors,
            ];
        }
    }

    public function actionUpdate(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $type = Yii::$app->request->get('type');
        $tonnage = Yii::$app->request->get('tonnage');
        $month = Yii::$app->request->get('month');
        $newPrice = Yii::$app->request->post('price');

        if (empty($type) || empty($month) || empty($tonnage) || empty($newPrice)) {
            return [
                'status' => 'ошибка',
                'message' => 'Не все данные переданы.',
            ];
        }
        $rawType = Type::find()->where(['name' => $type])->one();
        $monthModel = Month::find()->where(['name' => $month])->one();
        $tonnageModel = Tonnage::find()->where(['value' => $tonnage])->one();

        if (!$rawType || !$monthModel || !$tonnageModel) {
            return [
                'status' => 'ошибка',
                'message' => 'Некорректные данные для типа сырья, месяца или тоннажа.',
            ];
        }

        $priceModel = Price::find()
            ->where(['raw_type_id' => $rawType->id])
            ->andWhere(['month_id' => $monthModel->id])
            ->andWhere(['tonnage_id' => $tonnageModel->id])
            ->one();

        if (!$priceModel) {
            return [
                'status' => 'ошибка',
                'message' => 'Запись для обновления не найдена.',
            ];
        }

        $priceModel->price = $newPrice;

        if ($priceModel->save()) {
            return [
                'status' => 'успешно',
                'message' => 'Цена успешно обновлена.',
            ];
        } else {
            return [
                'status' => 'ошибка',
                'message' => 'Не удалось обновить цену.',
                'errors' => $priceModel->errors,
            ];
        }
    }


    public function actionDelete(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $type = Yii::$app->request->get('type');
        $month = Yii::$app->request->get('month');
        $tonnage = Yii::$app->request->get('tonnage');

        if (empty($type) || empty($month) || empty($tonnage)) {
            return [
                'status' => 'ошибка',
                'message' => 'Не все данные переданы.',
            ];
        }

        $rawType = Type::find()->where(['name' => $type])->one();
        $monthModel = Month::find()->where(['name' => $month])->one();
        $tonnageModel = Tonnage::find()->where(['value' => $tonnage])->one();

        if (!$rawType || !$monthModel || !$tonnageModel) {
            return [
                'status' => 'ошибка',
                'message' => 'Некорректные данные для типа сырья, месяца или тоннажа.',
            ];
        }

        $priceModel = Price::find()
            ->where(['raw_type_id' => $rawType->id])
            ->andWhere(['month_id' => $monthModel->id])
            ->andWhere(['tonnage_id' => $tonnageModel->id])
            ->one();

        if (!$priceModel) {
            return [
                'status' => 'ошибка',
                'message' => 'Запись для удаления не найдена.',
            ];
        }

        if ($priceModel->delete()) {
            return [
                'status' => 'успешно',
                'message' => 'Запись успешно удалена.',
            ];
        } else {
            return [
                'status' => 'ошибка',
                'message' => 'Не удалось удалить запись.',
                'errors' => $priceModel->errors,
            ];
        }
    }
}
