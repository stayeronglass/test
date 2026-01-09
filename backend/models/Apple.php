<?php
declare(strict_types=1);

namespace backend\models;

use backend\exceptions\AppleException;
use yii\db\ActiveRecord;
use yii\db\Exception;

class Apple extends ActiveRecord
{
    public const STATUS_ON_TREE = 'ON_TREE';
    public const STATUS_FALLEN = 'FALLEN';
    public const STATUS_EATEN = 'EATEN';
    public const STATUS_ROTTEN = 'ROTTEN';

    public array $colors = [
        'White', 'Silver', 'Gray', 'Black', 'Red', 'Maroon', 'Yellow', 'Olive', 'Lime', 'Green',
    ];
    private array $statuses = [
        self::STATUS_ON_TREE => 'На дереве', self::STATUS_FALLEN => 'Упало', self::STATUS_EATEN => 'Надкусано', self::STATUS_ROTTEN => 'Гнилое'
    ];

    private array $map = [
        self::STATUS_ON_TREE => [self::STATUS_FALLEN => true],
        self::STATUS_FALLEN => [
            self::STATUS_EATEN   => true,
            self::STATUS_ROTTEN  => true
        ],
        self::STATUS_EATEN => [self::STATUS_EATEN  => true],
    ];

    public function rules(): array
    {
        return [
            [['color'], 'required'], //цвет (устанавливается при создании объекта случайным)

            [['grown_date'], 'required'], //дата появления (устанавливается при создании объекта случайным unixTmeStamp)
            [['grown_date'], 'integer', 'min' => 1, 'max' => time()], //дата появления (устанавливается при создании объекта случайным unixTmeStamp)

            [['status'], 'required'],

            [['fall_date'], 'integer', 'max' => time()], //дата падения (устанавливается при падении объекта с дерева)

            [['size'], 'required'], //статус (на дереве / упало / гнилое / съеденое)
            [['size'], 'integer','min' => 0, 'max' => 100], //сколько осталось (%)
        ];
    }


    public function statusText()
    {
        return $this->statuses[$this->status];
    }

    /**
     * удалить (когда полностью съедено)
     *
     * @return Apple
     * @throws Exception
     * @throws AppleException
     * @throws \Throwable
     */
    public function remove(): Apple
    {
        if (0 !== $this->size) {
            throw new AppleException("Нельзя удалить несьеденное яблоко!");
        }

        $this->delete();

        return $this;
    }

    /**
     * - упасть
     *
     * @return Apple
     * @throws Exception
     * @throws AppleException
     */
    public function fallToGround(): Apple
    {
        $this->changeStatus(self::STATUS_FALLEN);
        $this->fall_date = time();
        $this->save();

        return $this;
    }

    /**
     * @throws Exception
     * @throws AppleException
     */
    public function rot(): Apple
    {
        $this->changeStatus(self::STATUS_ROTTEN);
        return $this;
    }

    /**
     * съесть
     * @param $percent int процент откушенной части
     * @return Apple
     * @throws AppleException
     * @throws Exception
     * @throws \Throwable
     */
    public function eat(int $percent): Apple
    {
        if ($percent > 100) {
            throw new AppleException("Нельзя съесть больше чем все яблоко!");
        }

        if (($this->size - $percent) < 0) {
            throw new AppleException("Нельзя съесть больше чем все яблоко!");
        }

        $this->size = ($this->size - $percent);
        if (0 === $this->size) {
            $this->remove();
        } else {
            $this->changeStatus(self::STATUS_EATEN);
        }

        return $this;
    }

    /**
     * @throws AppleException
     */
    public function hasActionFallDown(): bool
    {
        return $this->hasAction(self::STATUS_FALLEN);
    }

    /**
     * @throws AppleException
     */
    public function hasActionEat(): bool
    {
        return $this->hasAction(self::STATUS_EATEN);
    }


    /**
     * @throws AppleException
     */
    private function hasAction($action): bool
    {
        if (!\array_key_exists($action, $this->statuses)) {
            throw new AppleException("Неизвестное действие {$action}!");
        }

        return !empty($this->map[$this->status][$action]);
    }

    /**
     * @throws AppleException
     * @throws Exception
     */
    private function changeStatus($new)
    {
        if ($this->hasAction($new)) {
            $this->status = $new;
            $this->save();
        } else {
            throw new AppleException("Невозможно перевести яблоко в статус {$new}!");
        }
    }


}