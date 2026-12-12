<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Tests\Fixtures;

/**
 * The suite runs twice in CI: with integer user / group ids (the default) and
 * with UUIDs (CUSTOM_REPORTS_TEST_KEYS=uuid), as an app on UUID keys uses it.
 */
final class TestKeys
{
    public static function uuid(): bool
    {
        return getenv('CUSTOM_REPORTS_TEST_KEYS') === 'uuid';
    }

    public static function type(): string
    {
        return self::uuid() ? 'uuid' : 'int';
    }

    /** An audience group id: $n, or a fixed UUID made from it. */
    public static function group(int $n): int|string
    {
        return self::uuid() ? sprintf('00000000-0000-4000-8000-%012d', $n) : $n;
    }
}
