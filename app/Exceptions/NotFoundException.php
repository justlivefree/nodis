<?php

namespace App\Exceptions;

use App\Exceptions\Base\BaseException;

class NotFoundException extends BaseException
{
    protected int $statusCode = 404;
    protected string $defaultMessage = "Not found";
}
