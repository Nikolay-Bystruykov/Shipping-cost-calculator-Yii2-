<?php
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\CalculationHistorySearch $searchModel */

$this->title = 'История расчетов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="calculation-history-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'visible' => Yii::$app->user->can('admin'),
            ],
            'type',
            'tonnage',
            'month',
            'created_at',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {delete}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('Просмотр', ['view', 'id' => $model->id]);
                    },
                    'delete' => function ($url, $model) {
                        if (Yii::$app->user->can('admin')) {
                            return Html::a('Удалить', ['delete', 'id' => $model->id], [
                                'data' => [
                                    'confirm' => 'Вы уверены, что хотите удалить этот элемент?',
                                    'method' => 'post',
                                ],
                            ]);
                        }
                    },
                ],
            ],
        ],
    ]); ?>
</div>
