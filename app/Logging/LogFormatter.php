<?php

namespace App\Logging;


use Illuminate\Log\Logger;
use Monolog\Formatter\LineFormatter;

class LogFormatter
{
    public function __invoke(Logger $logger)
    {
        foreach ($logger->getHandlers() as $handler) {
            $handler->setFormatter(
                new LineFormatter(
                    '[%datetime%] [%level_name%] [%context.request-id%] - %message%',
                    allowInlineLineBreaks: true,
                    ignoreEmptyContextAndExtra: true
                )
            );
        }
    }
}
