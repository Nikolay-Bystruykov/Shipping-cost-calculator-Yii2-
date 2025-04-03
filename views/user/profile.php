<?php

use app\models\user\User;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css', [
    'depends' => [\yii\web\YiiAsset::class]
]);
$this->title = 'Профиль';
$user = User::findOne(['id' => Yii::$app->user->id]);
?>

<div class="container mt-4">
    <h2><?= $this->title ?></h2>

    <?= DetailView::widget([
        'model' => $user,
        'attributes' => [
            'name',
            'email',
            [
                'attribute' => 'password',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::tag('div',
                        Html::tag('span', '••••••••', [
                            'id' => 'passwordField',
                            'style' => 'font-weight: bold; flex-grow: 1;',
                        ]) .
                        Html::button('<i class="bi bi-eye"></i>', [
                            'id' => 'togglePassword',
                            'class' => 'btn btn-link p-0',
                            'style' => 'font-size: 18px; text-decoration: none; color: black;',
                        ]),
                        ['class' => 'd-flex align-items-center justify-content-between']
                    );
                },
            ],
            [
                'attribute' => 'created_at',
                'format' => ['datetime', 'php:d.m.Y H:i'],
                'label' => 'Дата регистрации'
            ],
        ],
    ]) ?>
</div>

<?php
$script = <<< JS
document.getElementById('togglePassword').addEventListener('click', function() {
    let passwordField = document.getElementById('passwordField');
    let icon = this.querySelector('i');

    if (passwordField.innerText === '••••••••') {
        passwordField.innerText = '{$user->password}';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordField.innerText = '••••••••';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
JS;
$this->registerJs($script);
?>
