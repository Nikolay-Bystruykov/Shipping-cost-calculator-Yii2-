<?php

use yii\db\Migration;

/**
 * Class m250312_154008_fill_tonnages_table
 */
class m250312_154008_fill_tonnages_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("
        INSERT INTO tonnages (value) VALUES (25), (50), (75), (100)
        ");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250312_154008_fill_tonnages_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250312_154008_fill_tonnages_table cannot be reverted.\n";

        return false;
    }
    */
}
