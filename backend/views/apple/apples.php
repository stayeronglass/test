<?php

/** @var array $apples */
/** @var Pagination $pagination */
/** @var Apple $apple */

use yii\data\Pagination;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap5\LinkPager;

?>
    <h1>Яблоки</h1>

<p>
    <?= Html::a('Вырастить яблоки', ['apple/grow'], ['class' => 'btn btn-success']) ?>
</p>

    <?php
        echo GridView::widget([
                'dataProvider' => $apples,
                'columns' => [
                        [
                                'header' => '№',
                                'attribute' => 'id',
                        ],
                        [
                                'header' => 'Цвет',
                                'attribute' => 'color',
                        ],
                        [
                                'header' => 'Размер',
                                'attribute' => 'size',
                                'value' => function ($apple) {
                                    return $apple->size/100;
                                },
                        ],
                        [
                                'header' => 'Статус',
                                'attribute' => 'status',
                                'value' => function ($apple) {
                                    return $apple->statusText();
                                },
                        ],
                        [
                                'header' => 'Дата появления',
                                'attribute' => 'grown_date',
                                'format' => ['datetime', 'php:d.m.Y H:i:s'],
                        ],
                        [
                                'header' => 'Дата падения',
                                'attribute' => 'fall_date',
                                'format' => 'relativeTime',
                        ],
                        [
                                'class' => 'yii\grid\ActionColumn',
                                'header' => 'Действия',
                                'template' => '{fallButton} {eatButton}',
                                'buttons' => [
                                        'fallButton' => function ($url, $apple, $key) {
                                            if ($apple->hasActionFallDown()){
                                                return Html::a('Сбить', ['apple/fall', 'id' => $apple->id], ['class' => 'btn btn-success']);
                                            }
                                            return null;
                                        },
                                        'eatButton' => function ($url, $apple, $key) {
                                            if ($apple->hasActionEat()) {
                                                $form  = Html::beginForm(['apple/eat'], 'post', ['id' => $apple->id]);
                                                $form .= ' <div class="form-group mb-2">';
                                                $form .= Html::hiddenInput('id', $apple->id, );
                                                $form .= Html::textInput('percent', '', [
                                                        'required' => 'required',
                                                        'type' => 'number',
                                                        'step' => '1',
                                                        'min'  => '1',
                                                        'max'  => '100',
                                                        'class' => 'form-control', 'id' => 'percent', 'placeholder' => '%'
                                                ]);
                                                $form .= Html::submitButton('Съесть', ['class' => 'form-control btn btn-primary']);
                                                $form .= '</div>';
                                                $form .= Html::endForm();

                                                return $form;
                                            }
                                            return null;
                                        },
                                ],
                        ],

                ],
                'emptyText' => 'Яблоки еще не выросли',
                'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
                'pager' => [
                     'class' => LinkPager::class,
                     'options' => ['class' => 'pagination justify-content-center'],
                     'maxButtonCount' => 5,
                ],
        ]);
    ?>
