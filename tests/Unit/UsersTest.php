<?php

declare(strict_types=1);

namespace AhmedNour\CustomReports\Tests\Unit;

use AhmedNour\CustomReports\Support\Users;
use AhmedNour\CustomReports\Tests\Fixtures\User;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use LogicException;
use PHPUnit\Framework\TestCase;

final class UsersTest extends TestCase
{
    protected function tearDown(): void
    {
        Container::setInstance(null);
    }

    public function test_integer_ids_stay_integers(): void
    {
        $this->keys('int');
        $user = (new User)->forceFill(['id' => '42']);

        $this->assertSame(42, Users::id($user));
        $this->assertTrue(Users::is(42, $user));
        $this->assertTrue(Users::is('42', $user));
        $this->assertFalse(Users::is(7, $user));
        $this->assertFalse(Users::is(null, $user));
    }

    public function test_uuid_ids_are_compared_as_strings(): void
    {
        $this->keys('uuid');
        $id = '9f2c3a1e-7b4d-4c8e-9a10-0123456789ab';
        $user = (new class extends User
        {
            public $incrementing = false;

            protected $keyType = 'string';
        })->forceFill(['id' => $id]);

        $this->assertSame($id, Users::id($user));
        $this->assertTrue(Users::is($id, $user));
        $this->assertFalse(Users::is(0, $user));
        $this->assertFalse(Users::is('9f2c3a1e-7b4d-4c8e-9a10-000000000000', $user));
    }

    public function test_an_unknown_key_type_is_refused(): void
    {
        $this->keys('bigint');

        $this->expectException(LogicException::class);
        Users::keyType();
    }

    private function keys(string $type): void
    {
        $container = new Container;
        $container->instance('config', new Repository(['custom-reports' => ['user_key_type' => $type, 'audience_key_type' => 'int']]));
        Container::setInstance($container);
    }
}
