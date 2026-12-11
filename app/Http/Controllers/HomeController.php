<?php

namespace App\Http\Controllers;

use App\Models\Ambassador;
use App\Models\CommitteeMember;
use App\Models\GalleryItem;
use App\Models\NewsEvent;
use App\Models\SiteSetting;
use App\Support\PublicImageUrl;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $siteContent = $this->siteContent();

        return view('home', [
            'siteContent' => $siteContent,
            'texts' => $siteContent['texts'],
            'branding' => $siteContent['branding'],
            'pageType' => 'home',
        ]);
    }

    public function content(): JsonResponse
    {
        $response = response()->json($this->absoluteAssetUrls($this->siteContent()));
        $response->headers->set('Cache-Control', 'no-store');

        return $response;
    }

    public function profiles(): View
    {
        return $this->collectionPage(
            'profiles',
            'Profile of Former Ambassadors',
            'Browse the full AFNA diplomatic directory and member biographies.',
            Ambassador::query()->orderBy('sort_order')->get(),
        );
    }

    public function news(): View
    {
        return $this->collectionPage(
            'news',
            'Official News & AFNA Events',
            'Read AFNA announcements, news, statements, and event details.',
            NewsEvent::query()->orderBy('sort_order')->get(),
        );
    }

    public function gallery(): View
    {
        return $this->collectionPage(
            'gallery',
            'AFNA Photo Gallery',
            'Explore photographs from AFNA events, meetings, and visits.',
            GalleryItem::query()->orderBy('sort_order')->get(),
        );
    }

    private function collectionPage(string $type, string $title, string $description, Collection $items): View
    {
        $settings = SiteSetting::query()->whereIn('key', ['theme', 'texts', 'branding'])->get()->mapWithKeys(
            fn (SiteSetting $setting): array => [$setting->key => $setting->value],
        );
        $texts = $settings->get('texts', []);
        $pageTextPrefix = [
            'profiles' => 'profilesPage',
            'news' => 'newsPage',
            'gallery' => 'galleryPage',
        ][$type];

        return view('collection', [
            'type' => $type,
            'pageTitle' => $texts[$pageTextPrefix.'Title'] ?? $title,
            'description' => $texts[$pageTextPrefix.'Description'] ?? $description,
            'items' => $items,
            'theme' => $settings->get('theme', []),
            'texts' => $texts,
            'branding' => $settings->get('branding', []),
            'pageType' => $type,
        ]);
    }

    private function siteContent(): array
    {
        $settings = SiteSetting::query()->get()->mapWithKeys(
            fn (SiteSetting $setting): array => [$setting->key => $setting->value],
        );

        return [
            'theme' => $settings->get('theme', []),
            'branding' => $settings->get('branding', []),
            'texts' => $settings->get('texts', []),
            'styles' => $settings->get('styles', []),
            'hero' => $settings->get('hero', ['photos' => []]),
            'popups' => $settings->get('popups', []),
            'popup_auto' => $settings->get('popup_auto', true),
            'popup_delay' => $settings->get('popup_delay', 0.5),
            'objectives' => $settings->get('objectives', []),
            'executive_committee' => CommitteeMember::query()->orderBy('sort_order')->get()->toArray(),
            'members' => Ambassador::query()->orderBy('sort_order')->get()->toArray(),
            'news_events' => NewsEvent::query()->orderBy('sort_order')->get()->toArray(),
            'gallery' => GalleryItem::query()->orderBy('sort_order')->get()->toArray(),
        ];
    }

    private function absoluteAssetUrls(array $content): array
    {
        foreach ($content as $key => $value) {
            if (is_array($value)) {
                $content[$key] = $this->absoluteAssetUrls($value);

                continue;
            }

            if (! in_array($key, ['logo', 'photo', 'image', 'popup_image'], true) ||
                ! is_string($value) ||
                $value === '') {
                continue;
            }

            $path = PublicImageUrl::fromStoredPath($value);
            $content[$key] = preg_match('~^(?:[a-z][a-z0-9+.-]*:|//)~i', $path)
                ? $path
                : url($path);
        }

        return $content;
    }
}
