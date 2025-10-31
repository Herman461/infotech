<?php
namespace app\seeders;

use Faker\Factory as Faker;
use yii\db\Connection;
use yii\helpers\Console;

abstract class BaseSeeder
{
    protected $faker;
    protected Connection $db;

    public function __construct()
    {
        $this->faker = Faker::create('ru_RU');
        $this->db = \Yii::$app->db;
    }

    protected function info(string $message): void
    {
        echo Console::ansiFormat($message . PHP_EOL, [Console::FG_GREEN]);
    }

    abstract public function run(): void;

    public function rollback(): void {}
}
