<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebRoutesTest extends TestCase
{
    public function test_root_redirects_to_game(): void
    {
        $this->get('/')
            ->assertRedirect('/game/');
    }
}
