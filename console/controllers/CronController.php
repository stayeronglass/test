<?php
namespace console\controllers;

use yii\console\Controller;
use backend\models\Apple;
use yii\console\ExitCode;
use yii\db\Exception;

class CronController extends Controller
{

    public function actionIndex(): int
    {
        $message = "Яблоки гниют \r\n";
        echo $message;
        \Yii::info($message);

        try {
            $transaction = \Yii::$app->db->beginTransaction();
            $query  = Apple::find()->where([
                'status' => Apple::STATUS_FALLEN,
            ])->andWhere([
                '<', 'fall_date', time() - 5*3600
            ]);

            $command = $query->createCommand();

            echo $command->sql . "\r\n";

            echo $command->getRawSql() . "\r\n";
$apples = $query->all();
            foreach ($apples as $apple) {
                $apple->rot();

                if (!$apple->save()) {
                    throw new Exception("Model save failed: " . implode(',', $apple->getErrors()));
                }

                $message = "Яблоко {$apple->id} сгнило \r\n";
                echo $message;
                \Yii::info($message);
            }
            $transaction->commit();


        } catch (\Exception $e) {
            \Yii::error("Model save failed: " . $e->getMessage());
            return  ExitCode::UNSPECIFIED_ERROR;
        }


        $message = "Все яблоки сгнили";
        echo $message;
        \Yii::info($message);

        return ExitCode::OK;
    }

}