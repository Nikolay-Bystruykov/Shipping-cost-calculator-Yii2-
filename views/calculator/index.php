<?php

/** @var \app\models\CalculationForm $model */
/** @var \app\models\CalculationRepository $repository */
/** @var bool $showCalculation */

use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>

<style>
    td.with-border {
        border: 2px solid green;
    }
</style>

<div class="text-center mb-4 mt-3">
    <h1>Калькулятор стоимости доставки сырья</h1>
</div>

<div class="row justify-content-center">
    <div class="col-md-6 border rounded-3 p-4 shadow">

        <?php
            $form = ActiveForm::begin([
                'id' => 'calculator-form',
                'enableAjaxValidation' => true,
                'validationUrl' => ['calculator/validate-form'],
            ]);
        ?>

        <div class="mb-3">
            <?= $form->field($model, 'month')
                ->label('Месяц')
                ->DropdownField(array_map(function ($item) {
                    return mb_convert_case($item, MB_CASE_TITLE, 'UTF-8');
                },  array_combine($repository->getMonths(), $repository->getMonths())), [
                    'prompt' => 'Выберите значение',
                ]);
            ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'tonnage')
                ->label('Тоннаж')
                ->DropdownField(array_combine($repository->getTonnages(), $repository->getTonnages()), [
                    'prompt' => 'Выберите значение',
                ])
            ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'type')
                ->label('Тип сырья')
                ->DropdownField(array_map(function ($item) {
                    return mb_convert_case($item, MB_CASE_TITLE, 'UTF-8');
                }, array_combine($repository->getTypes(), $repository->getTypes())), [
                    'prompt' => 'Выберите значение',
                ])
            ?>
        </div>

        <div class="form-group">
            <div class="col-lg-offset-1 col-lg-11">
                <?= Html::submitButton('Рассчитать', ['class' => 'btn btn-success', 'id' => 'calculate-button']) ?>
                <?= Html::a('Сброс', ['/calculator/index'], ['class' => 'btn btn-danger', 'type' => 'button']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>

<?php if (\Yii::$app->session->hasFlash('error') === true): ?>
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="alert alert-danger">
                <?= \Yii::$app->session->getFlash('error') ?>
            </div>
        </div>
    </div>
<?php endif ?>

<div id="calculation-result-container"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#calculate-button').click(function(event) {
        event.preventDefault();

        var form = $('#calculator-form');
        var formData = form.serialize();

        $.ajax({
            url: '/calculator/calculate',
            type: 'POST',
            data: formData,
            success: function(data) {
                $('#calculation-result-container').html(data);
            },
            error: function(response) {
                $('#calculation-result-container').html('<div class="alert alert-danger">Произошла ошибка при выполнении запроса.</div>');
                console.error('Ошибка:', response);
            }
        });
    });
});
</script>

