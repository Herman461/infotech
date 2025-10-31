<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%author}}`.
 */
class m251031_034843_create_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'fullname' => $this->string(255)->notNull()
        ]);

        $this->createIndex('idx-author-fullname', '{{%author}}', 'fullname');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-author-fullname', '{{%author}}');
        $this->dropTable('{{%author}}');
    }
}
