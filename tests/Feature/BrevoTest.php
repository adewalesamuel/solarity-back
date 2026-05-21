<?php

namespace Tests\Feature;

use App\Brevo\Brevo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BrevoTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_returns_contact_list(): void
    {
        $brevo = new Brevo();
        $contacts = $brevo->getContacts();

        $this->assertIsObject($contacts);
    }

    public function test_list_name_id_map_return_array(): void {
        $this->assertIsArray(Brevo::$listNameIdMap);
    }
}
