<?php

namespace App\Exceptions;

use App\Exceptions\Base\BaseException;

class InvalidCredentialsException extends BaseException
{
    protected int $statusCode = 401;
    protected string $defaultMessage = 'Invalid credentials';
}
