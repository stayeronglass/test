<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%apple}}`.
 */
class m260105_132908_create_apple_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%apple}}', [
            'id' => $this->primaryKey(),
            'color' => $this->string(10)->notNull(),
            'grown_date' => $this->bigInteger()->notNull(),
            'fall_date' => $this->bigInteger()->null(),
            'status' => $this->string(100)->notNull(),
            'size' => $this->tinyInteger()->notNull()->defaultValue(100),
        ]);

        $this->createIndex('idx-apple-fall-date', 'apple', 'fall_date');
        $this->createIndex('idx-apple-grown-date', 'apple', 'grown_date');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%apple}}');
    }
}
