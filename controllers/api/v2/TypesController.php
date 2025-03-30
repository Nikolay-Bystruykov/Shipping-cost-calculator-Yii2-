<?php

namespace app\controllers\api\v2;

use Yii;
use app\models\Type;

class TypesController extends \yii\web\Controller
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

        $types = (new \yii\db\Query())
            ->select('name')
            ->from('raw_types')
            ->column();

        return $types;
    }

    public function actionCreate(): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $request = Yii::$app->request;

        $data = $request->getBodyParams();
        $name = $data['type'] ?? null;

        if (empty($name)) {
            return [
                'status' => 'ошибка',
                'message' => 'Тип сырья не вписан',
            ];
        }

        $existingType = Type::find()->where(['name' => $name])->one();
        if ($existingType) {
            return [
                'status' => 'ошибка',
                'message' => 'Тип сырья с таким названием уже существует.',
            ];
        }

        $type = new Type();
        $type->name = $name;

        if ($type->validate()) {
            if ($type->save()) {
                return [
                    'status' => 'успешно',
                    'data' => $type,
                ];
            } else {
                return [
                    'status' => 'ошибка',
                    'message' => 'Ошибка при сохранении типа',
                ];
            }
        } else {
            return [
                'status' => 'ошибка',
                'errors' => $type->errors,
            ];
        }
    }

    public function actionDelete($id): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $type = Type::findOne($id);

        if (!$type) {
            return ['message' => "Тип с id=$id не найден"];
        }

        if ($type->delete()) {
            return ['message' => "Тип с id=$id успешно удален"]; 
        } else {
            return [
                'status' => 'ошибка',
                'message' => 'Не удалось удалить тип.', 
            ];
        }
    }
}
