<?php

namespace app\commands;

use Throwable;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;
use yii;
use app\models\CalculationRepository;
use app\components\calculator\queue\ResultRenderer;

class CalculateController extends Controller
{
    public string|null $month=null;
    public int|null $tonnage=null;
    public string|null $type=null;

    public function options($actionID)
    {
        return ['month', 'type', 'tonnage'];
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        if (!$this->month) {
            $this->stdout(
                "Необходимо указать месяц\n",
                Console::FG_RED
            );
            return ExitCode::USAGE;
        }
        elseif (!$this->type) {
            $this->stdout("Необходимо указать тип сырья\n",
                Console::FG_RED
                );
            return ExitCode::USAGE;
        }
        elseif (!$this->tonnage) {
            $this->stdout("Необходимо указать тоннаж\n",
                Console::FG_RED
                );
            return ExitCode::USAGE;
        }

        $repository = new CalculationRepository(
            Yii::$app->params['lists'],
            Yii::$app->params['prices'],
        );
        $month    = mb_strtolower($this->month);
        $type     = mb_strtolower($this->type);
        $tonnage  = (int) $this->tonnage;
        
        try {
            $price = $repository->getPrice($month, $tonnage, $type);
        }
        catch (Throwable $e) {
            $this->stdout(
                "Расчет стоимости не выполнен.\n".
                "Причина: Стоимость для указанных параметров отсутствует",
                Console::FG_RED
            );
            return ExitCode::OK;
        }

        $price = $repository->getPrice($month, $tonnage, $type);
        $priceList = $repository->getPriceListByRawType($type);
        
        $state = [
            'request' => [
                'month' => $this->month,
                'tonnage' => $this->tonnage,
                'type' => $this->type,
            ],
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