<?php

namespace Tests\Feature;

use Tests\TestCase;

class KontakTest extends TestCase
{
    public function test_halaman_kontak_dapat_diakses(): void
    {
        $response = $this->get('/kontak');

        $response->assertStatus(200);
        $response->assertSee('Pusat Kontak');
        $response->assertSee('Alamat Kampus Utama');
    }
}