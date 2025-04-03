<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\rbac\DbManager;

class RbacController extends Controller
{
    public function actionInit()
    {
        $authManager = Yii::$app->authManager;

        $authManager->removeAll();

        $user  = $authManager->createRole('user');
        $admin  = $authManager->createRole('admin');

        $logout = $authManager->createPermission('/user/logout');
        $history = $authManager->createPermission('/user/history');
        $profile = $authManager->createPermission('/user/profile');
        $usersList = $authManager->createPermission('/user/userlist');

        $authManager->add($logout);
        $authManager->add($history);
        $authManager->add($profile);
        $authManager->add($usersList);

        $authManager->add($user);
        $authManager->add($admin);

        $authManager->addChild($user, $profile);
        $authManager->addChild($user, $history);

        $authManager->addChild($admin, $usersList);
        $authManager->addChild($admin, $profile);
        $authManager->addChild($admin, $history);
    }

    public function actionAssign($roleName, $user_id)
    {
        $authManager = Yii::$app->authManager;

        $role = $authManager->getRole($roleName);
        if (null === $role) {
            echo "Роль '$roleName' не найдена.\n";
            return;
        }

        // Назначьте роль пользователю
        $authManager->assign($role, $user_id);
        echo "Роль '$roleName' назначена пользователю с ID $user_id.\n";
    }
}