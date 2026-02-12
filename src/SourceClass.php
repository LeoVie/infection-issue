<?php

namespace App;

/** @infection-ignore-all */
class Logger
{
    public function info(string $message, array $context): void
    {
        print($message . count($context));
    }
}

class SourceClass
{
    public function __construct(private readonly Logger $logger) {}

    public function handle(): int
    {
        $this->logger->info('foo', [
            'foo' => 'bar',
            'bar' => json_decode('{"foo":"bar"}', true)
        ]);

        return 1;
    }
}