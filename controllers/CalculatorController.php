<?php

namespace app\controllers;

use app\contracts\CalculatorRepositoryInterface;
use Yii;

use yii\web\Controller;
use app\models\{
    CalculationForm,
    CalculationHistory
};
use app\components\calculator\CalculationResultsService;

class CalculatorController extends Controller
{
    public function __construct(
        $id,
        $module,
        private CalculatorRepositoryInterface $repository,
        private CalculationResultsService $resultsService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): string
    {
        $model = new CalculationForm();

        $showCalculation = false;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $this->resultsService->handle($model);
            if ($this->repository->isPriceExists($model->month, (int) $model->tonnage, $model->type) === true) {

                $calculationHistory = new CalculationHistory();
                $calculationHistory->user_id = Yii::$app->user->id;
                $calculationHistory->type = $model->type;
                $calculationHistory->tonnage = (int) $model->tonnage;
                $calculationHistory->month = $model->month;
                $calculationHistory->result = $this->repository->getPrice($model->month, (int) $model->tonnage, $model->type);
                $calculationHistory->created_at = date('Y-m-d H:i:s', time());
                //$history->user_id = Yii::$app->user->id;

                if ($calculationHistory->save()) {
                    // Успешно сохранено
                    $showCalculation = true;
                } else {
                    Yii::$app->session->setFlash('error', 'Не удалось сохранить историю расчетов');
                    $showCalculation = true;
                }
            }

            if ($this->repository->isPriceExists($model->month, (int) $model->tonnage, $model->type) === false) {

                Yii::$app->session->setFlash('error', 'Стоимость для указанных параметров отсутствует');

                Yii::$app->response->statusCode = 404;
            }
        }

        return $this->render('index', [
            'repository' => $this->repository,
            'model' => $model,
            'showCalculation' => $showCalculation,
        ]);
    }

}