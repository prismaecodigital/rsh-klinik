<?php

namespace Tests\Feature\Services;

use App\Services\ClinicContentService;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class ClinicContentServiceTest extends TestCase
{
    #[TestWith(['2026-12-07 08:00', true])]
    #[TestWith(['2026-12-07 19:59', true])]
    #[TestWith(['2026-12-05 10:00', true])]
    #[TestWith(['2026-12-07 07:59', false])]
    #[TestWith(['2026-12-07 20:00', false])]
    #[TestWith(['2026-12-06 10:00', false])]
    public function test_is_open_now_follows_monday_to_saturday_hours(string $moment, bool $expected): void
    {
        $now = CarbonImmutable::parse($moment, 'Asia/Jakarta');

        $this->assertSame($expected, app(ClinicContentService::class)->isOpenNow($now));
    }

    public function test_whatsapp_url_encodes_the_prefilled_message(): void
    {
        $url = app(ClinicContentService::class)->whatsappUrl('Halo Klinik');

        $this->assertSame('https://wa.me/6281310882505?text=Halo%20Klinik', $url);
    }
}
