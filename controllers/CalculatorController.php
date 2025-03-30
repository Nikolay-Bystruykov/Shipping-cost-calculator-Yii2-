<?php

namespace app\controllers;

use Yii;

use yii\widgets\ActiveForm;
use yii\web\Controller;
use app\models\{
    CalculationForm,
    CalculationRepository
};
use app\components\calculator\CalculationResultsService;

class CalculatorController extends Controller
{
    public function actionIndex(): string
    {
        $model = new CalculationForm();
        $repository = new CalculationRepository(
            Yii::$app->params['lists'],
            Yii::$app->params['prices'],
        );

        $showCalculation = false;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            (new CalculationResultsService($repository))->handle($model);
            if ($repository->isPriceExists($model->month, (int) $model->tonnage, $model->type)) {
                $showCalculation = true;
            } else {
                Yii::$app->session->setFlash('error', 'Стоимость для указанных параметров отсутствует');
                Yii::$app->response->statusCode = 404;
            }
        }

        return $this->render('index', [
            'repository' => $repository,
            'model' => $model,
            'showCalculation' => $showCalculation,
        ]);
    }

    public function actionValidateForm()
    {
        $model = new CalculationForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }
    }

    public function actionCalculate()
    {
        $model = new CalculationForm();
        $repository = new CalculationRepository(
            Yii::$app->params['lists'],
            Yii::$app->params['prices'],
        );

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            (new CalculationResultsService($repository))->handle($model);

            if ($repository->isPriceExists($model->month, (int) $model->tonnage, $model->type)) {
                $html = $this->renderPartial('_calculation_result', [
                    'repository' => $repository,
                    'model' => $model,
                ]);
                return $html;
            } else {
                Yii::$app->response->statusCode = 404;
                return 'Стоимость для указанных параметров отсутствует';
            }
        }

        Yii::$app->response->statusCode = 400;
        return 'Некорректные данные формы';
    }
}
