<?php

namespace app\seeders;

use app\models\Book;

class BookSeeder extends BaseSeeder
{
    public function __construct(private int $count = 50)
    {
        parent::__construct();
    }

    public function run(): void
    {


        for ($i = 0; $i < $this->count; $i++) {
            $book = new Book([
                'title' => $this->faker->sentence(3),
                'year' => $this->faker->numberBetween(1800, 2025),
                'description' => $this->faker->paragraph,
                'isbn' => $this->faker->isbn13,
                'img_filename' => $this->faker->uuid . '.jpg',
            ]);
            $book->save(false);
        }
        $this->info("Книги успешно созданы");
    }
}
