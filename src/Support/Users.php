<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/**
 * The app's user model, as the engine sees it: any Authenticatable Eloquent
 * model, named by `custom-reports.user_model` (the auth provider's model
 * when unset). Owners, viewers and authors are stored by its id, an integer
 * or a UUID / ULID string (`custom-reports.user_key_type`).
 */
final class Users
{
    public const array KEY_TYPES = ['int', 'uuid', 'ulid'];

    public static function id(Authenticatable $user): int|string
    {
        $id = $user->getAuthIdentifier();

        return self::keyType() === 'int' ? (int) $id : (string) $id;
    }

    /** Whether a stored user id ($stored: owner_id, viewer_id, …) is $user. */
    public static function is(mixed $stored, Authenticatable $user): bool
    {
        return (is_int($stored) || is_string($stored)) && (string) $stored === (string) self::id($user);
    }

    /** 'int' | 'uuid' | 'ulid' — the user model's primary key. */
    public static function keyType(): string
    {
        return self::validKeyType(config('custom-reports.user_key_type', 'int'), 'user_key_type');
    }

    /** 'int' | 'uuid' | 'ulid' — the audience groups' ids. */
    public static function audienceKeyType(): string
    {
        return self::validKeyType(config('custom-reports.audience_key_type', 'int'), 'audience_key_type');
    }

    private static function validKeyType(mixed $type, string $key): string
    {
        if (! is_string($type) || ! in_array($type, self::KEY_TYPES, true)) {
            throw new LogicException("Set custom-reports.{$key} to 'int', 'uuid' or 'ulid'.");
        }

        return $type;
    }

    /**
     * @return class-string<Model>
     */
    public static function model(): string
    {
        $model = config('custom-reports.user_model') ?? config('auth.providers.users.model');

        if (! is_string($model) || ! is_subclass_of($model, Model::class)) {
            throw new LogicException('Set custom-reports.user_model to the app\'s Eloquent user model.');
        }

        return $model;
    }
}
