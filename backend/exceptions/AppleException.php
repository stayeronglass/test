<?php

namespace backend\exceptions;

class AppleException extends \Exception
{
    public function __construct($statusCode, $message = null, $code = 0)
    {
        if ($message === null) {
            $message = \Yii::t('app', 'A custom error occurred.');
        }
        parent::__construct($statusCode, $message, $code);
    }
}