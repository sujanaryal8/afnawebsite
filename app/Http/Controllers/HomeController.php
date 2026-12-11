<?php

namespace App\Http\Controllers;

use App\Models\Ambassador;
use App\Models\CommitteeMember;
use App\Models\GalleryItem;
use App\Models\NewsEvent;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = SiteSetting::query()->get()->mapWithKeys(
            fn (SiteSetting $setting): array => [$setting->key => $setting->value],
        );

        $siteContent = [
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

        return view('home', [
            'siteContent' => $siteContent,
            'texts' => $siteContent['texts'],
            'branding' => $siteContent['branding'],
            'pageType' => 'home',
        ]);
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
}
