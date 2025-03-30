<?php

namespace app\controllers\api\v2;

use Yii;
use app\models\Tonnage;

class TonnagesController extends \yii\web\Controller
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

        $tonnages = (new \yii\db\Query())
            ->select('value')
            ->from('tonnages')
            ->column();

        return $tonnages;
    }

    public function actionCreate(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $request = Yii::$app->request;

        $jsontonnage = $request->getBodyParams();
        $value = $jsontonnage['tonnage'] ?? null;


        if (empty($value)) {
            return [
                'status' => 'ошибка',
                'message' => 'Тоннаж не вписан',
            ];
        }

        $existingTonnage = Tonnage::find()->where(['value' => $value])->one();
        if ($existingTonnage) {
            return [
                'status' => 'ошибка',
                'message' => 'Тоннаж уже существует.',
            ];
        }

        $tonnage = new Tonnage();
        $tonnage->value = $value;

        if ($tonnage->validate()) {
            if ($tonnage->save()) {
                return [
                    'status' => 'успешно',
                    'data' => $tonnage,
                ];
            } else {
                return [
                    'status' => 'ошибка',
                    'message' => 'Ошибка при сохранении тоннажа',
                ];
            }
        } else {
            return [
                'status' => 'ошибка',
                'errors' => $tonnage->errors,
            ];
        }
    }

    public function actionDelete($id): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $tonnage = Tonnage::findOne($id);

        if (!$tonnage) {
            return ['message' => "Тоннаж с id=$id не найден"];
        }

        if ($tonnage->delete()) {
            return ['message' => "Тоннаж с id=$id успешно удален"]; 
        } else {
            return [
                'status' => 'ошибка',
                'message' => 'Не удалось удалить тоннаж.', 
            ];
        }
    }
}
