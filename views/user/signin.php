<?php

use app\models\user\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/**
 * @var User $model
 * @var bool $error
 * @var string $errorMessage
 */

?>
<div class="container">
    <div class="text-start mb-4 mt-3">
        <h3>Авторизация пользователя</h3>
    </div>

    <div class="row justify-content-start">
        <div class="col-md-6 p-3 shadow ">
            <?php $form = ActiveForm::begin() ?>
            <div class="form-group">
                <div class="mb-3">
                    <?= $form->field($model, 'email')->textInput() ?>
                    <?= $form->field($model, 'password')->textInput() ?>
                </div>
            </div>
            <?= Html::submitButton('Войти', ['class' => 'btn btn-success d-grid gap-2 col-3 mx-auto mb-2']) ?>
            <?= Html::a('Зарегистрироваться', Url::toRoute('signup'), ['class' => 'fw-light d-grid gap-2 col-3 mx-auto text-center']) ?>
            <?php ActiveForm::end() ?>
        </div>
    </div>
    <?php if ($error): ?>
        <div class="row justify-content-start mt-4">
            <div class="col-md-6">
                <div class="alert alert-danger">
                    <?= $errorMessage ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
