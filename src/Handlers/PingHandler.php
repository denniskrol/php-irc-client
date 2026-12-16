<?php
declare(strict_types=1);

namespace Denniskrol\Irc\Handlers;

use Denniskrol\Irc\Client;
use Denniskrol\Irc\Handler;
use Denniskrol\Irc\Message;

/**
 * Repond to ping with a pong
 */
final class PingHandler implements Handler
{
    public function __invoke(Client $client, Message $message): void
    {
        if ($message->isPing()) {
            $client->write($message->pong());
        }
    }
}
