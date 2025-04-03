<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%calculation_history}}`.
 */
class m250401_212758_create_calculation_history_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%calculation_history}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'type' => $this->string()->notNull(),
            'tonnage' => $this->integer()->notNull(),
            'month' => $this->string()->notNull(),
            'result' => $this->decimal()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%calculation_history}}');
    }
}
