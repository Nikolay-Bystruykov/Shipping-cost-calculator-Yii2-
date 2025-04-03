<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\models\user\User;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Dropdown;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <title>
        <?= Html::encode($this->title) ?>
    </title>
    <?php $this->head() ?>

</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>
    <header>

        <?php
        if (!Yii::$app->authManager->checkAccess(Yii::$app->user->id ?? 0, 'user')) {
            NavBar::begin([
                'brandLabel' => \Yii::$app->name,
                'brandUrl'   => ['calculator/index'],
                'options' => ['class' => 'navbar navbar-expand-lg navbar-light bg-warning'], // используем navbar-expand-lg
            ]);

// Убираем навигацию с классом collapse
            echo '<div class="container-fluid d-flex justify-content-between">';

            echo Nav::widget([
                'options' => ['class' => 'navbar-nav ms-auto'],
                'items' => [
                    ['label' => 'Войти', 'url' => ['user/signin']],
                ],
            ]);

            echo '</div>';

            NavBar::end();
        } else {
            $menuItems = [
                ['label' => 'Профиль', 'url' => ['user/profile']],
                ['label' => 'История', 'url' => ['history/history']],
            ];

            if (Yii::$app->authManager->checkAccess(Yii::$app->user->id ?? 0, 'admin')) {
                $menuItems[] = ['label' => 'Список пользователей', 'url' => ['user/userlist']];
            }

            $menuItems[] = ['label' => 'Выйти', 'url' => ['user/logout']];

            NavBar::begin([
                'brandLabel' => \Yii::$app->name,
                'brandUrl'   => ['calculator/index'],
                'options' => ['class' => 'navbar navbar-expand-lg navbar-light bg-warning'], // используем navbar-expand-lg
            ]);
            echo '<div class="dropdown ms-auto">';
            echo Html::button(Html::encode(User::findOne(['id' => Yii::$app->user->id])->name), [
                'class' => 'btn btn-link nav-link dropdown-toggle text-decoration-none text-dark position-static',
                'data-bs-toggle' => 'dropdown',
                'aria-expanded' => 'false',
            ]);

            echo Dropdown::widget([
                'options' => [
                    'class' => 'dropdown-menu',
                ],
                'encodeLabels' => false,
                'items' => $menuItems,
            ]);
            echo '</div>';

            NavBar::end();
        }
        ?>
    </header>

    <main id="main" class="flex-shrink-0 mt-4" role="main">
        <div class="container">
            <?php if (empty($this->params['breadcrumbs']) === false): ?>
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            <?php endif ?>
            <?= $content ?>
        </div>
    </main>

    <footer class="navbar fixed-bottom navbar-light bg-light">
        <div class="container">
            <span class="navbar-text">
              &copy; Практикум "ЭФКО Цифровые решения" <?= date('Y') ?>
            </span>
        </div>
    </footer>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>