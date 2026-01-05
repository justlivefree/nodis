<?php

namespace App\Exceptions;

use App\Exceptions\Base\BaseException;

class BadRequestException extends BaseException
{
    protected int $statusCode = 400;
    protected string $defaultMessage = "Bad request";
}
