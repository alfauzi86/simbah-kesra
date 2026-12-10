<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_redirects_to_the_admin_dashboard(): void
    {
        $this->get('/')
            ->assertRedirect(route('admin.dashboard'));
    }
}
