<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_the_configured_administrator(): void
    {
        config([
            'admin.name' => 'Administrator',
            'admin.username' => 'test-admin',
            'admin.password' => 'rahasia-test-123',
            'admin.email' => null,
        ]);

        $this->seed(AdminSeeder::class);

        $admin = User::where('username', 'test-admin')->first();

        $this->assertNotNull($admin);
        $this->assertSame('Administrator', $admin->name);
        $this->assertNull($admin->email);
        $this->assertNotSame('rahasia-test-123', $admin->password);
        $this->assertTrue(Hash::check('rahasia-test-123', $admin->password));
    }

    public function test_it_updates_the_existing_administrator_instead_of_creating_a_duplicate(): void
    {
        config([
            'admin.username' => 'test-admin',
            'admin.password' => 'rahasia-test-123',
            'admin.email' => null,
        ]);

        $this->seed(AdminSeeder::class);

        config(['admin.password' => 'PasswordBaru123']);

        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::where('username', 'test-admin')->count());
        $this->assertTrue(
            Hash::check('PasswordBaru123', User::where('username', 'test-admin')->first()->password)
        );
    }

    public function test_it_requires_credentials_in_the_environment(): void
    {
        config([
            'admin.username' => null,
            'admin.password' => null,
        ]);

        $this->expectException(RuntimeException::class);

        $this->seed(AdminSeeder::class);
    }
}
