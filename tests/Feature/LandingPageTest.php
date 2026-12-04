<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_home_route_renders_landing_page_with_clinic_name(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Klinik RUKUN Medika Sentul');
        $response->assertSee('Layanan Kesehatan untuk Anda dan Keluarga');
    }

    public function test_landing_page_lists_every_service_tab(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Dokter Umum');
        $response->assertSee('Poli Gigi');
        $response->assertSee('IGD & Tindakan Medis');
        $response->assertSee('Fisioterapi');
        $response->assertSee('Vaksinasi');
        $response->assertSee('Farmasi');
    }

    public function test_landing_page_shows_every_doctor_with_schedule(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('dr. Susy Theresia, MMRs.');
        $response->assertSee('Senin–Sabtu, 08.00–14.00');
        $response->assertSee('drg. Anggita Prawesti W');
        $response->assertSee('Kamis–Jumat, 14.00–20.00');
    }

    public function test_contact_actions_link_to_whatsapp_and_phone(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('https://wa.me/6281310882505', false);
        $response->assertSee('tel:081310882505', false);
    }

    public function test_landing_page_does_not_load_cdn_scripts(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee('cdn.tailwindcss.com');
        $response->assertDontSee('unpkg.com');
    }
}
