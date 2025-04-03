<?php

namespace app\controllers;

use app\models\user\User;
use Yii;
use yii\web\Controller;
use yii\web\Response;

class UserController extends Controller
{
    public function actionSignup(): string|Response
    {
        if (Yii::$app->authManager->checkAccess(Yii::$app->user->id, 'user')) {
            return $this->redirect(['calculator/index']);
        }

        $model = new User();

        if (Yii::$app->request->isPost === false) {
            return $this->render('signup', ['model' => $model, 'error' => false]);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->user->login($model);
            Yii::$app->authManager->revokeAll($model->id);
            Yii::$app->authManager->assign(
                Yii::$app->authManager->getRole('user'),
                $model->id
            );

            return $this->redirect(['calculator/index']);
        }

        return $this->render('signup', ['model' => $model, 'error' => true]);
    }

    public function actionSignin(): string|Response
    {
        if (Yii::$app->authManager->checkAccess(Yii::$app->user->id, 'user')) {
            return $this->redirect(['calculator/index']);
        }

        $model = new User();

        if (Yii::$app->request->isPost === false) {
            return $this->render('signin', ['model' => $model, 'error' => false, 'errorMessage' => '']);
        }

        if ($model->load(Yii::$app->request->post())) {
            $model = User::findOne(['email' => $model->email, 'password' => $model->password]);

            if ($model === null) {
                return $this->render('signin', [
                    'model' => $model,
                    'error' => true,
                    'errorMessage' => 'Неверный логин или пароль'
                ]);
            }

            Yii::$app->user->login($model);

            return $this->redirect(['calculator/index']);
        }

        return $this->render('signin', [
            'model' => $model,
            'error' => true,
            'errorMessage' => 'Произошла ошибка при авторизации'
        ]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->redirect(['site/index']);
    }

    public function actionProfile(): string
    {
        return $this->render('profile');
    }

    // public function actionHistory():
}