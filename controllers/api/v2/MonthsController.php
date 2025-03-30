<?php

namespace app\controllers\api\v2;

use Yii;
use app\models\Month;

class MonthsController extends \yii\web\Controller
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
                    'delete' => ['DELETE'],
                ],
            ],
        ];
    }

    public function actionIndex(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $months = (new \yii\db\Query())
            ->select('name')
            ->from('months')
            ->column();

        return $months;
    }

    public function actionCreate(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $request = Yii::$app->request;

        $data = $request->getBodyParams();
        $name = $data['month'] ?? null;


        if (empty($name)) {
            return [
                'status' => 'ошибка',
                'message' => 'Месяц не вписан',
            ];
        }

        $existingMonth = Month::find()->where(['name' => $name])->one();
        if ($existingMonth) {
            return [
                'status' => 'ошибка',
                'message' => 'Месяц с таким названием уже существует.',
            ];
        }

        $month = new Month();
        $month->name = $name;

        if ($month->validate()) {
            if ($month->save()) {
                return [
                    'status' => 'успешно',
                    'data' => $month,
                ];
            } else {
                return [
                    'status' => 'ошибка',
                    'message' => 'Ошибка при сохранении месяца',
                ];
            }
        } else {
            return [
                'status' => 'ошибка',
                'errors' => $month->errors,
            ];
        }
    }

    public function actionDelete($id): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $month = Month::findOne($id);

        if (!$month) {
            return ['message' => "Месяц с id=$id не найден"];
        }

        if ($month->delete()) {
            return ['message' => "Месяц с id=$id успешно удален"]; 
        } else {
            return [
                'status' => 'ошибка',
                'message' => 'Не удалось удалить месяц.', 
            ];
        }
    }
}
