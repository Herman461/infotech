<?php

namespace app\commands;

use yii\console\Controller;
use app\seeders\AuthorSeeder;
use app\seeders\BookSeeder;
use app\seeders\BookAuthorSeeder;
use app\seeders\SubscriptionSeeder;
use app\seeders\UserSeeder;

class SeedController extends Controller
{
    public $authors = 10;
    public $books = 30;
    public $subscriptions = 15;

    public function options($actionID)
    {
        return ['authors', 'books', 'subscriptions'];
    }

    /**
     * php yii seed/run
     */
    public function actionRun()
    {
        (new AuthorSeeder($this->authors))->run();
        (new BookSeeder($this->books))->run();
        (new BookAuthorSeeder())->run();
        (new SubscriptionSeeder($this->subscriptions))->run();
        (new UserSeeder())->run();
    }

    /**
     * php yii seed/rollback
     */
    public function actionRollback()
    {
        (new SubscriptionSeeder())->rollback();
        (new BookAuthorSeeder())->rollback();
        (new BookSeeder())->rollback();
        (new AuthorSeeder())->rollback();
        (new UserSeeder())->run();
    }
}
