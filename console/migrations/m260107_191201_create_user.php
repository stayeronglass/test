<?php

use backend\models\User;
use common\models\User as BaseUser;
use yii\db\Migration;

class m260107_191201_create_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $user = new User();
        $user->username = 'admin';
        $user->email = 'admin@example.com';
        $user->setPassword('admin');
        $user->generateAuthKey();
        $user->status =  BaseUser::STATUS_ACTIVE;

        return $user->save();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m260107_191201_create_user cannot be reverted.\n";

        return false;
    }

}
