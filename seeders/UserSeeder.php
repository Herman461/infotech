<?php

namespace app\seeders;

use app\models\User;

class UserSeeder extends BaseSeeder
{
    public function __construct(private int $count = 1)
    {
        parent::__construct();
    }

    public function run(): void
    {
        $user = new User([
            'username' => 'test',
            'password_hash' => \Yii::$app->security->generatePasswordHash('qwerty123'),
            'auth_key' => \Yii::$app->security->generateRandomString(),
        ]);
        $user->save(false);

        $this->info("auth token: $user->auth_key");
        $this->info("Пользователь успешно создан");
    }
}
