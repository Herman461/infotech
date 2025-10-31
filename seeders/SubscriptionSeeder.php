<?php
namespace app\seeders;

use app\models\Subscription;
use app\models\Author;

class SubscriptionSeeder extends BaseSeeder
{
    private int $count;

    public function __construct(int $count = 15)
    {
        parent::__construct();
        $this->count = $count;
    }

    public function run(): void
    {
        $authors = Author::find()->all();

        for ($i = 0; $i < $this->count; $i++) {
            $author = $this->faker->randomElement($authors);
            $subscription = new Subscription([
                'author_id' => $author->id,
                'contact' => $this->faker->phoneNumber,
            ]);
            $subscription->save(false);
        }

        $this->info("Подписки созданы");
    }

    public function rollback(): void
    {
        Subscription::deleteAll();
        $this->info("Подписки удалены");
    }
}
