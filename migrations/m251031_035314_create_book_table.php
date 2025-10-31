<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%book}}`.
 */
class m251031_035314_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->integer(4),
            'description' => $this->text(),
            'isbn' => $this->string(32),
            'img_filename' => $this->string(255),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-book-year', '{{%book}}', 'year');
        $this->createIndex('ux-book-isbn', '{{%book}}', 'isbn', true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('ux-book-isbn', '{{%book}}');
        $this->dropIndex('idx-book-year', '{{%book}}');

        $this->dropTable('{{%book}}');
    }
}
