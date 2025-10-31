<?php
namespace app\seeders;

use app\models\Book;
use app\models\Author;
use Yii;

class BookAuthorSeeder extends BaseSeeder
{
    public function run(): void
    {
        $this->info("Привязка авторов к книгам");

        $books = Book::find()->all();
        $authors = Author::find()->all();

        foreach ($books as $book) {
            $randAuthors = $this->faker->randomElements($authors, rand(1, 3));
            foreach ($randAuthors as $author) {
                Yii::$app->db->createCommand()->insert('book_author', [
                    'book_id' => $book->id,
                    'author_id' => $author->id,
                ])->execute();
            }
        }
    }

    public function rollback(): void
    {
        Yii::$app->db->createCommand()->truncateTable('book_author')->execute();
        $this->info("Связи книга-автор удалены");
    }
}
