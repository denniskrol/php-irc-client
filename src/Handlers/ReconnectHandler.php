<?php
declare(strict_types=1);

namespace Denniskrol\Irc\Handlers;

use Denniskrol\Irc\Client;
use Denniskrol\Irc\Handler;
use Denniskrol\Irc\Message;

/**
 * Reconnects to the server in case of ERROR message
 */
final class ReconnectHandler implements Handler
{
    private int $n = 2;

    public function __invoke(Client $client, Message $message): void
    {
        if ($message->isError()) {
            $this->n++;
            // naive backoff sleep
            sleep($this->n);
            $client->restart();
        }
    }
}
