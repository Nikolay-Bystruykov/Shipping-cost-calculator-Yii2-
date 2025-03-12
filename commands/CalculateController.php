<?php

namespace app\commands;

use Throwable;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;
use yii;
use app\models\CalculationRepository;
use app\components\calculator\queue\ResultRenderer;
use app\models\ConsoleTaskForm;

class CalculateController extends Controller
{
    public string|null $month = null;
    public int|null $tonnage = null;
    public string|null $type = null;

    public function options($actionID)
    {
        return ['month', 'type', 'tonnage'];
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $model = new ConsoleTaskForm([
            'month' => $this->month,
            'type' => $this->type,
            'tonnage' => $this->tonnage,
        ]);

        if (!$model->validate()) {
            // Выводим сообщения об ошибках валидации
            foreach ($model->errors as $attribute => $errors) {
                foreach ($errors as $error) {
                    $this->stdout("$attribute: $error\n", Console::FG_RED);
                }
            }
            return ExitCode::USAGE;
        }

        $repository = new CalculationRepository(
            Yii::$app->params['lists'],
            Yii::$app->params['prices'],
        );
        $month    = mb_strtolower($model->month);
        $type     = mb_strtolower($model->type);
        $tonnage  = (int) $model->tonnage;

        try {
            $price = $repository->getPrice($month, $tonnage, $type);
        } catch (Throwable $e) {
            $this->stdout(
                "Расчет стоимости не выполнен.\n" .
                    "Причина: Стоимость для указанных параметров отсутствует",
                Console::FG_RED
            );
            return ExitCode::OK;
        }

        $price = $repository->getPrice($month, $tonnage, $type);
        $priceList = $repository->getPriceListByRawType($type);

        $state = [
            'request' => $model,
            'result' => [
                'price' => $price,
                'price_list' => $priceList,
            ],
        ];

        $renderer = new ResultRenderer($this);
        $renderer->render($state);

        return ExitCode::OK;
    }
}
