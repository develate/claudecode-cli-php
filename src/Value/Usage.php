<?php

declare(strict_types=1);

namespace Develate\ClaudecodeCli\Value;

final readonly class Usage
{
    /**
     * @param int|null $cacheCreationOneHourInputTokens the part of `cacheCreationInputTokens` written with a
     *                                                  one-hour lifetime, or null when the CLI did not split it
     */
    public function __construct(
        public int $inputTokens = 0,
        public int $outputTokens = 0,
        public int $cacheReadInputTokens = 0,
        public int $cacheCreationInputTokens = 0,
        public ?int $cacheCreationOneHourInputTokens = null,
    ) {
    }

    /** @param array<string, mixed>|null $data */
    public static function fromArray(?array $data): self
    {
        $data ??= [];
        // Message and result usage nests the split; `modelUsage` keeps it flat.
        $split = $data['cache_creation'] ?? null;
        $oneHour = (is_array($split) ? $split['ephemeral_1h_input_tokens'] ?? null : null)
            ?? $data['cacheCreationEphemeral1hInputTokens']
            ?? null;

        return new self(
            inputTokens: self::integer($data, 'input_tokens', 'inputTokens'),
            outputTokens: self::integer($data, 'output_tokens', 'outputTokens'),
            cacheReadInputTokens: self::integer($data, 'cache_read_input_tokens', 'cacheReadInputTokens'),
            cacheCreationInputTokens: self::integer($data, 'cache_creation_input_tokens', 'cacheCreationInputTokens'),
            cacheCreationOneHourInputTokens: is_numeric($oneHour) ? (int) $oneHour : null,
        );
    }

    public function totalTokens(): int
    {
        return $this->inputTokens + $this->cacheReadInputTokens + $this->cacheCreationInputTokens + $this->outputTokens;
    }

    public function uncachedInputTokens(): int
    {
        return $this->inputTokens;
    }

    public function cacheHitRatio(): float
    {
        $input = $this->inputTokens + $this->cacheReadInputTokens + $this->cacheCreationInputTokens;

        return $input === 0 ? 0.0 : $this->cacheReadInputTokens / $input;
    }

    /** @param array<string, mixed> $data */
    private static function integer(array $data, string $snake, string $camel): int
    {
        $value = $data[$snake] ?? $data[$camel] ?? 0;

        return is_numeric($value) ? (int) $value : 0;
    }
}
