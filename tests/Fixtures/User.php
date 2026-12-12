<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Tests\Fixtures;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** The test app's user — any Authenticatable model works, on integer or UUID keys (TestKeys). */
class User extends Authenticatable
{
    use HasUuids;
    use Notifiable;

    protected $guarded = [];

    /** @return list<string> */
    public function uniqueIds(): array
    {
        return TestKeys::uuid() ? [$this->getKeyName()] : [];
    }
}
