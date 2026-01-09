<?php

namespace backend\controllers;

use backend\models\Apple;
use backend\exceptions\AppleException;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Exception;
use yii\web\Controller;
use yii\filters\AccessControl;

class AppleController extends Controller
{

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Allows only authenticated users
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {

        $apples = new ActiveDataProvider([
            'query'      => Apple::find(),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('apples', [
            'apples' => $apples,
        ]);
    }

    public function actionGrow(): \yii\web\Response
    {
        $amount = mt_rand(1,100);
        try {
            $transaction = Yii::$app->db->beginTransaction();
            if ($amount > 100) throw new AppleException("НЕльзя вырастить больше 100 яблок одновременно!");

            $apples = [];
            for ($i = 1; $i <= $amount; $i++) {
                $a = new Apple();
                $a->grown_date = \mt_rand(1, time());
                $a->fall_date = null;
                $a->status = $a::STATUS_ON_TREE;
                $a->size = 100;
                $a->color = $a->colors[\mt_rand(0, count($a->colors) - 1)];

                $apples[] = $a;
            }


            /** @var Apple $apple */
            foreach ($apples as $apple) {
                if (!$apple->save()) {
                    throw  new Exception("Model save failed: " . implode(',', $apple->getErrors()));
                }
            }
            $transaction->commit();
            $message = Yii::t('app', 'Вырастили {n, plural, =0{яблок} =1{одно яблоко} one{# яблоко} few{# яблока} many{# яблок} other{# яблок}}!', ['n' => $amount]);
            Yii::$app->session->setFlash('success', $message);

        } catch (AppleException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            $transaction->rollBack();
        } catch (\Exception $e) {
            Yii::error("Model save failed: " . $e->getMessage());
            $transaction->rollBack();
            throw $e;
        }

        return $this->redirect(['apple/index']);
    }

    public function actionEat(): \yii\web\Response
    {
        $id = Yii::$app->request->post()['id'];
        $percent = Yii::$app->request->post()['percent'];

        try {
            $apple = Apple::findOne($id);

            if ($apple === null) {
                throw new AppleException("Нет такого яблока!");
            }

            $apple->eat($percent);
            if ($apple->size > 0){
                Yii::$app->session->setFlash('success', "Надкусили {$percent}% яблока!");
            } else {
                Yii::$app->session->setFlash('success', "Съели всё яблоко!");
            }

        } catch (AppleException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        } catch (\Exception $e) {
            Yii::error("Fall To Ground failed: " . $e->getMessage());
            throw $e;
        }

        return $this->redirect(['apple/index']);
    }


    public function actionFall(int $id): \yii\web\Response
    {
        try {
            $apple = Apple::findOne($id);

            if ($apple === null) {
                throw new AppleException("Нет такого яблока!");
            }
            $apple->fallToGround();
            Yii::$app->session->setFlash('success', "Сбили яблоко с дерева!");

        } catch (AppleException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        } catch (\Exception $e) {
            Yii::error("Fall To Ground failed: " . $e->getMessage());
            throw $e;
        }

        return $this->redirect(['apple/index']);
    }

}