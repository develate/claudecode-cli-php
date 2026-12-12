<?php

declare(strict_types=1);

namespace Develate\ClaudecodeCli\Value;

/**
 * Reads a point in time the way Claude Code reports one.
 *
 * Its payloads use epoch seconds, epoch milliseconds and ISO 8601 strings,
 * depending on the field and the release, so all three are accepted. Anything
 * else is null rather than an error: a timestamp is never worth failing a run.
 *
 * @internal
 */
final class Timestamp
{
    public static function parse(mixed $value): ?\DateTimeImmutable
    {
        if (is_numeric($value)) {
            $seconds = (float) $value;
            if ($seconds > 10_000_000_000) {
                $seconds /= 1000;
            }

            return (new \DateTimeImmutable())->setTimestamp((int) $seconds);
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return new \DateTimeImmutable($value);
        } catch (\Exception) {
            return null;
        }
    }
}
