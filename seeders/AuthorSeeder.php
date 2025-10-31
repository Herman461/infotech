<?php

namespace app\seeders;

use app\models\Author;

class AuthorSeeder extends BaseSeeder
{
    private int $count;

    public function __construct(int $count = 20)
    {
        parent::__construct();
        $this->count = $count;
    }

    public function run(): void
    {
        for ($i = 0; $i < $this->count; $i++) {
            $author = new Author([
                'fullname' => $this->faker->name,
            ]);
            $author->save(false);
        }

        $this->info("Авторы успешно созданы");
    }

    public function rollback(): void
    {
        Author::deleteAll();
        $this->info("Авторы удалены");
    }
}
