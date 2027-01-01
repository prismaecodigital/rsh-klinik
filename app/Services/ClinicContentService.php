<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class ClinicContentService
{
    /**
     * @return array{seo: array<string, string>, brandName: string, navLinks: Collection<int, array<string, mixed>>, navCta: array<string, mixed>, hero: array<string, mixed>, trust: array<string, mixed>, services: Collection<int, array<string, mixed>>, doctors: array<string, mixed>, whyUs: array<string, mixed>, faq: array<string, mixed>, location: array<string, mixed>, contact: array<string, string>, year: int}
     */
    public function landingData(?CarbonInterface $now = null): array
    {
        $now ??= now(config('clinic.hours.timezone'));

        return [
            'seo' => config('clinic.seo'),
            'brandName' => config('clinic.brand.name'),
            'navLinks' => $this->navLinks(),
            'navCta' => $this->resolveCta(config('clinic.nav.cta')),
            'hero' => [...$this->withResolvedCta(config('clinic.hero')), 'hoursLabel' => config('clinic.hours.hero_label')],
            'trust' => config('clinic.trust'),
            'services' => $this->services(),
            'doctors' => $this->doctors(),
            'whyUs' => $this->whyUs(),
            'faq' => [...config('clinic.faq'), 'items' => collect(config('clinic.faq.items'))],
            'location' => [...config('clinic.location'), 'openNow' => $this->isOpenNow($now), 'hoursLabel' => config('clinic.hours.location_label')],
            'contact' => $this->contact(),
            'year' => $now->year,
        ];
    }

    /**
     * Data the shared public layout needs on pages other than the landing page.
     *
     * @return array<string, mixed>
     */
    public function layoutData(): array
    {
        return [
            'seo' => config('clinic.seo'),
            'brandName' => config('clinic.brand.name'),
            'navLinks' => $this->navLinks(route('home')),
            'navCta' => $this->resolveCta(config('clinic.nav.cta')),
            'contact' => $this->contact(),
            'year' => now(config('clinic.hours.timezone'))->year,
        ];
    }

    /**
     * Menu entries with their URLs. An entry with children is a dropdown.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function navLinks(string $baseUrl = ''): Collection
    {
        $resolve = fn (array $link): array => [
            ...$link,
            'href' => isset($link['route']) ? route($link['route']) : $baseUrl.'#'.$link['id'],
        ];

        return collect(config('clinic.nav.links'))
            ->map(fn (array $link): array => isset($link['children'])
                ? [...$link, 'children' => array_map($resolve, $link['children'])]
                : $resolve($link));
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function services(): Collection
    {
        return collect(config('clinic.services'))
            ->map(fn (array $service): array => [...$this->withResolvedCta($service), 'items' => collect($service['items'])]);
    }

    /**
     * @return array<string, mixed>
     */
    public function doctors(): array
    {
        $section = config('clinic.doctors');

        return [...$this->withResolvedCta($section), 'items' => collect($section['items'])];
    }

    /**
     * @return array<string, mixed>
     */
    public function whyUs(): array
    {
        $section = config('clinic.why_us');

        return [
            ...$section,
            'pillars' => collect($section['pillars']),
            'ccrc' => [...$section['ccrc'], 'highlights' => collect($section['ccrc']['highlights'])],
        ];
    }

    public function isOpenNow(CarbonInterface $now): bool
    {
        $openAt = $now->copy()->setTimeFromTimeString(config('clinic.hours.open'));
        $closeAt = $now->copy()->setTimeFromTimeString(config('clinic.hours.close'));

        return in_array($now->dayOfWeekIso, config('clinic.hours.days_iso'), true)
            && $now->greaterThanOrEqualTo($openAt)
            && $now->lessThan($closeAt);
    }

    public function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.config('clinic.contact.whatsapp_number');

        return $message === null ? $url : $url.'?text='.rawurlencode($message);
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>
     */
    private function withResolvedCta(array $section): array
    {
        return [...$section, 'cta' => $this->resolveCta($section['cta'])];
    }

    /**
     * @param  array{type: string, message?: string}  $cta
     * @return array<string, mixed>
     */
    private function resolveCta(array $cta): array
    {
        $href = $cta['type'] === 'phone'
            ? 'tel:'.config('clinic.contact.phone_tel')
            : $this->whatsappUrl($cta['message'] ?? null);

        return [...$cta, 'href' => $href];
    }

    /**
     * @return array<string, string>
     */
    private function contact(): array
    {
        $contact = config('clinic.contact');

        return [
            ...$contact,
            'telUrl' => 'tel:'.$contact['phone_tel'],
            'whatsappUrl' => $this->whatsappUrl(),
        ];
    }
}
