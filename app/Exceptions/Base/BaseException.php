<?php

namespace App\Exceptions\Base;

use Illuminate\Http\Response;
use RuntimeException;

abstract class BaseException extends RuntimeException
{
    protected int $statusCode;
    protected string $defaultMessage;

    public function render(): Response
    {
        $message = $this->getMessage();
        return response([
            'message' => $message ?: $this->defaultMessage
        ], $this->statusCode);
    }
}
