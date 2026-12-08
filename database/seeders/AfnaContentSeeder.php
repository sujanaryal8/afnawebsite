<?php

namespace Database\Seeders;

use App\Models\Ambassador;
use App\Models\CommitteeMember;
use App\Models\GalleryItem;
use App\Models\NewsEvent;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AfnaContentSeeder extends Seeder
{
    public function run(): void
    {
        $content = json_decode(
            File::get(database_path('seeders/afna-content.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $content = $this->moveLegacyImages($content);

        foreach ([
            'theme', 'branding', 'texts', 'styles', 'hero', 'popups',
            'popup_auto', 'popup_delay', 'objectives',
        ] as $key) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $content[$key] ?? []],
            );
        }

        foreach (array_values(array_filter(
            $content['executive_committee'] ?? [],
            fn (array $item): bool => trim(($item['name'] ?? '').($item['role'] ?? '')) !== '',
        )) as $position => $item) {
            CommitteeMember::updateOrCreate(
                ['sort_order' => $position],
                [...$item, 'sort_order' => $position],
            );
        }

        foreach (array_values(array_filter(
            $content['members'] ?? [],
            fn (array $item): bool => trim($item['name'] ?? '') !== '',
        )) as $position => $item) {
            Ambassador::updateOrCreate(
                ['sort_order' => $position],
                [...$item, 'sort_order' => $position],
            );
        }

        foreach (array_values($content['news_events'] ?? []) as $position => $item) {
            NewsEvent::updateOrCreate(
                ['sort_order' => $position],
                [...$item, 'sort_order' => $position],
            );
        }

        foreach (array_values($content['gallery'] ?? []) as $position => $item) {
            GalleryItem::updateOrCreate(
                ['sort_order' => $position],
                [...$item, 'sort_order' => $position],
            );
        }
    }

    private function moveLegacyImages(array $value): array
    {
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = $this->moveLegacyImages($item);

                continue;
            }

            if (! is_string($item) || ! preg_match('~^uploads/([A-Za-z0-9._-]+)$~', $item, $matches)) {
                continue;
            }

            $filename = $matches[1];
            $source = base_path('uploads/'.$filename);
            $destination = 'images/'.$filename;

            if (is_file($source) && Storage::disk('public')->missing($destination)) {
                Storage::disk('public')->put($destination, File::get($source));
            }

            $value[$key] = '/storage/'.$destination;
        }

        return $value;
    }
}
