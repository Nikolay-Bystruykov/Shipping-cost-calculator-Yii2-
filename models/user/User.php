<?php

namespace app\models\user;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $created_at
 * @property string $updated_at
 */
class User extends ActiveRecord implements IdentityInterface
{
    public string $passwordConfirm = '';

    public static function tableName()
    {
        return 'user';
    }

    public function attributeLabels(): array
    {
        return [
            'name' => 'Имя пользователя',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
            'passwordConfirm' => 'Подтвердите пароль'
        ];
    }

    public function rules(): array
    {
        return [
            [
                [
                    'name',
                    'email',
                    'password',
                    'passwordConfirm'
                ],
                'required',
                'message' => 'Обязательно к заполнению'
            ],
            [
                'passwordConfirm',
                'compare',
                'compareAttribute' => 'password',
                'message' => 'Пароли не совпадают'
            ],
            [
                'email',
                'email',
                'message' => 'Введите почту'
            ],
            [
                'email',
                'unique',
                'message' => 'Данная почта зарегистрирована'
            ],
             [
                 'name',
                 'match',
                 'pattern' => "/^[A-Za-zА-Яа-я]+$/u",
                 'message' => 'Имя должно содержать только буквы'
             ],
            [
                'password',
                'match',
                'pattern' => "/.*\d.*/",
                'message' => 'Пароль должен содержать хотя бы одну цифру'
            ],
            [
                'password',
                'match',
                'pattern' => "/^[A-Za-z0-9]+$/u",
                'message' => 'Пароль может содержать только числа и латинские буквы'
            ]
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {

    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {

    }

    public function validateAuthKey($authKey)
    {

    }
}