<?php

namespace App\Http\Controllers;

use App\Models\Ambassador;
use App\Models\CommitteeMember;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\NewsEvent;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class CmsController extends Controller
{
    private const BACKUP_TABLES = [
        'users',
        'site_settings',
        'executive_committee',
        'ambassadors',
        'news_events',
        'gallery_items',
        'contact_messages',
    ];

    public function index(): View
    {
        $settings = SiteSetting::query()->get()->mapWithKeys(
            fn (SiteSetting $setting): array => [$setting->key => $setting->value],
        );
        $content = [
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
        $messages = ContactMessage::query()->latest()->limit(100)->get();

        return view('admin.dashboard', [
            'content' => $content,
            'messages' => $messages,
            'unreadCount' => ContactMessage::query()->whereNull('read_at')->count(),
        ]);
    }

    public function updateContent(Request $request): JsonResponse
    {
        $hex = 'regex:/^#[0-9a-fA-F]{6}$/';
        $font = ['in:Plus Jakarta Sans,Merriweather,Playfair Display,Poppins,Inter,Lora,Roboto,Montserrat,Open Sans,Nunito,Mukta,Noto Sans Devanagari'];
        $imagePath = ['nullable', 'string', 'max:255', 'regex:~^(|/storage/images/[A-Za-z0-9_-][A-Za-z0-9._-]*\.(jpg|jpeg|png|webp|gif))$~i'];
        $validated = $request->validate([
            'theme' => ['required', 'array'],
            'theme.primary' => ['required', 'string', $hex],
            'theme.accent' => ['required', 'string', $hex],
            'theme.dark' => ['required', 'string', $hex],
            'theme.light' => ['required', 'string', $hex],
            'theme.crimson' => ['required', 'string', $hex],
            'theme.pageBg' => ['required', 'string', $hex],
            'theme.secA' => ['required', 'string', $hex],
            'theme.secB' => ['required', 'string', $hex],
            'theme.footerBg' => ['required', 'string', $hex],
            'theme.fontHead' => ['required', 'string', ...$font],
            'theme.fontBody' => ['required', 'string', ...$font],
            'theme.fontSerif' => ['required', 'string', ...$font],
            'branding' => ['required', 'array'],
            'branding.site_title' => ['nullable', 'string', 'max:200'],
            'branding.logo' => $imagePath,
            'texts' => ['required', 'array'],
            'texts.*' => ['nullable', 'string', 'max:5000'],
            'styles' => ['nullable', 'array'],
            'styles.*' => ['nullable', 'array'],
            'styles.*.color' => ['nullable', 'string', $hex],
            'styles.*.size' => ['nullable', 'numeric', 'min:8', 'max:96'],
            'styles.*.weight' => ['nullable', Rule::in(['400', '600', '700', '800'])],
            'styles.*.italic' => ['nullable', 'boolean'],
            'styles.*.font' => ['nullable', 'string', ...$font],
            'hero' => ['required', 'array'],
            'hero.rotation_seconds' => ['required', 'integer', 'min:1', 'max:60'],
            'hero.overlay' => ['required', 'integer', 'min:0', 'max:100'],
            'hero.photos' => ['present', 'array', 'max:20'],
            'hero.photos.*.image' => $imagePath,
            'hero.photos.*.caption' => ['nullable', 'string', 'max:200'],
            'popup_auto' => ['required', 'boolean'],
            'popup_delay' => ['required', 'numeric', 'min:0', 'max:120'],
            'popups' => ['required', 'array', 'max:2'],
            'popups.*.enabled' => ['nullable', 'boolean'],
            'popups.*.badge' => ['nullable', 'string', 'max:100'],
            'popups.*.name' => ['nullable', 'string', 'max:200'],
            'popups.*.title' => ['nullable', 'string', 'max:300'],
            'popups.*.photo' => $imagePath,
            'popups.*.popup_image' => $imagePath,
            'popups.*.paragraphs' => ['nullable', 'array', 'max:30'],
            'popups.*.paragraphs.*' => ['nullable', 'string', 'max:5000'],
            'popups.*.sign_off' => ['nullable', 'string', 'max:200'],
            'objectives' => ['present', 'array', 'max:30'],
            'objectives.*.text' => ['nullable', 'string', 'max:1000'],
            'executive_committee' => ['present', 'array', 'max:100'],
            'executive_committee.*.name' => ['nullable', 'string', 'max:200'],
            'executive_committee.*.role' => ['nullable', 'string', 'max:200'],
            'executive_committee.*.subtitle' => ['nullable', 'string', 'max:300'],
            'executive_committee.*.photo' => $imagePath,
            'executive_committee.*.badge_color' => ['nullable', 'string', 'max:30'],
            'executive_committee.*.is_president' => ['nullable', 'boolean'],
            'members' => ['present', 'array', 'max:300'],
            'members.*.name' => ['nullable', 'string', 'max:200'],
            'members.*.short_name' => ['nullable', 'string', 'max:200'],
            'members.*.host_mission' => ['nullable', 'string', 'max:200'],
            'members.*.host_label' => ['nullable', 'string', 'max:200'],
            'members.*.badge' => ['nullable', 'string', 'max:100'],
            'members.*.photo' => $imagePath,
            'members.*.role_line' => ['nullable', 'string', 'max:300'],
            'members.*.sub_line' => ['nullable', 'string', 'max:300'],
            'members.*.summary' => ['nullable', 'string', 'max:3000'],
            'members.*.tag' => ['nullable', 'string', 'max:100'],
            'members.*.bio' => ['nullable', 'string', 'max:10000'],
            'members.*.full_post' => ['nullable', 'string', 'max:300'],
            'members.*.gradient' => ['nullable', 'string', 'max:100'],
            'news_events' => ['present', 'array', 'max:200'],
            'news_events.*.category' => ['nullable', 'string', 'max:100'],
            'news_events.*.title' => ['nullable', 'string', 'max:300'],
            'news_events.*.photo' => $imagePath,
            'news_events.*.meta' => ['nullable', 'string', 'max:300'],
            'news_events.*.icon' => ['nullable', 'string', 'regex:/^fa-[a-z0-9-]+$/'],
            'news_events.*.description' => ['nullable', 'string', 'max:10000'],
            'news_events.*.link_text' => ['nullable', 'string', 'max:200'],
            'news_events.*.link_url' => ['required', 'string', 'max:2048', 'regex:/^(#|\/(?!\/)|https?:\/\/|mailto:)/i'],
            'news_events.*.header_style' => ['nullable', 'string', 'in:primary,dark,accent'],
            'news_events.*.external' => ['nullable', 'boolean'],
            'gallery' => ['present', 'array', 'max:200'],
            'gallery.*.image' => $imagePath,
            'gallery.*.title' => ['nullable', 'string', 'max:300'],
            'gallery.*.tag' => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated): void {
            foreach ([
                'theme', 'branding', 'texts', 'styles', 'hero', 'popups',
                'popup_auto', 'popup_delay', 'objectives',
            ] as $key) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $validated[$key] ?? []],
                );
            }

            $this->syncItems(CommitteeMember::class, $validated['executive_committee']);
            $this->syncItems(Ambassador::class, $validated['members']);
            $this->syncItems(NewsEvent::class, $validated['news_events']);
            $this->syncItems(GalleryItem::class, $validated['gallery']);
        });

        return response()->json(['ok' => true]);
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:6144'],
        ]);

        $file = $request->file('image');
        $imageInfo = @getimagesize($file->getRealPath());
        $mimeTypes = [
            IMAGETYPE_JPEG => ['image/jpeg', 'jpg'],
            IMAGETYPE_PNG => ['image/png', 'png'],
            IMAGETYPE_WEBP => ['image/webp', 'webp'],
            IMAGETYPE_GIF => ['image/gif', 'gif'],
        ];

        if (! $imageInfo || ! isset($mimeTypes[$imageInfo[2]])) {
            return response()->json(['message' => 'Choose a valid JPG, PNG, WEBP or GIF image.'], 422);
        }

        [$mime, $extension] = $mimeTypes[$imageInfo[2]];
        $contents = file_get_contents($file->getRealPath());
        $maxDimension = max($imageInfo[0], $imageInfo[1]);

        if ($maxDimension > 2000) {
            $contents = $this->resizeImage($contents, $mime, $imageInfo[0], $imageInfo[1]);
        }

        $filename = Str::uuid().'.'.$extension;
        Storage::disk('public')->put('images/'.$filename, $contents);

        return response()->json(['path' => '/storage/images/'.$filename], 201);
    }

    public function messages(): JsonResponse
    {
        return response()->json(
            ContactMessage::query()->latest()->limit(100)->get()->map(fn (ContactMessage $message): array => [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'subject' => $message->subject,
                'message' => $message->message,
                'read_at' => $message->read_at?->toIso8601String(),
                'received_at' => $message->created_at?->toIso8601String(),
            ]),
        );
    }

    public function markMessageRead(ContactMessage $message): JsonResponse
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return response()->json(['ok' => true, 'read' => (bool) $message->read_at]);
    }

    public function deleteMessage(ContactMessage $message): JsonResponse
    {
        $message->delete();

        return response()->json(['ok' => true]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        User::query()->findOrFail($request->user()->id)->update([
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Password changed successfully.');
    }

    public function updateLoginEmail(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
            'current_password' => ['required', 'current_password'],
        ]);

        $request->user()->update(['email' => $data['email']]);

        return redirect()->route('admin.dashboard')->with('success', 'Login email changed successfully.');
    }

    public function downloadBackup(): BinaryFileResponse
    {
        if (config('database.default') === 'sqlite' && DB::transactionLevel() === 0) {
            DB::select('PRAGMA wal_checkpoint(FULL)');
        }

        $backupDirectory = storage_path('app/backups');
        if (! is_dir($backupDirectory) && ! mkdir($backupDirectory, 0755, true) && ! is_dir($backupDirectory)) {
            throw new RuntimeException('Could not create the backup directory.');
        }

        $archivePath = $backupDirectory.'/afna-backup-'.now()->format('Ymd-His').'-'.Str::random(6).'.zip';
        $stagingDirectory = $backupDirectory.'/.staging-'.Str::uuid();
        if (! mkdir($stagingDirectory, 0755, true) && ! is_dir($stagingDirectory)) {
            throw new RuntimeException('Could not create the backup staging directory.');
        }

        $archive = new ZipArchive;
        $archiveIsOpen = false;

        try {
            if ($archive->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Could not create the backup archive.');
            }
            $archiveIsOpen = true;

            if (config('database.default') === 'sqlite' &&
                ! $archive->addFile(database_path('database.sqlite'), 'database/database.sqlite')) {
                throw new RuntimeException('Could not add the SQLite database to the backup.');
            }

            $tables = [];
            foreach (self::BACKUP_TABLES as $table) {
                $tables[$table] = DB::table($table)->orderBy('id')->get()
                    ->map(static fn (object $row): array => (array) $row)
                    ->all();
            }
            $portableBackup = json_encode(
                ['version' => 1, 'tables' => $tables],
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE,
            );
            if (! $archive->addFromString('database/content.json', $portableBackup)) {
                throw new RuntimeException('Could not add the portable database backup.');
            }

            $publicDisk = Storage::disk('public');
            foreach ($publicDisk->allFiles() as $file) {
                $input = $publicDisk->readStream($file);
                $stagedFile = $stagingDirectory.'/'.Str::uuid();
                $output = fopen($stagedFile, 'wb');
                if (! is_resource($input) || ! is_resource($output)) {
                    if (is_resource($input)) {
                        fclose($input);
                    }
                    if (is_resource($output)) {
                        fclose($output);
                    }
                    throw new RuntimeException('Could not stage an uploaded file for backup.');
                }

                $copiedBytes = stream_copy_to_stream($input, $output);
                fclose($input);
                fclose($output);
                if ($copiedBytes === false ||
                    ! $archive->addFile($stagedFile, 'storage/app/public/'.$file)) {
                    throw new RuntimeException('Could not add an uploaded file to the backup.');
                }
            }

            if (! $archive->close()) {
                throw new RuntimeException('Could not finish the backup archive.');
            }
            $archiveIsOpen = false;
        } catch (\Throwable $exception) {
            if ($archiveIsOpen) {
                $archive->close();
            }
            if (is_file($archivePath) && ! unlink($archivePath)) {
                throw new RuntimeException('Could not remove an incomplete backup archive.', 0, $exception);
            }
            throw $exception;
        } finally {
            if (is_dir($stagingDirectory) && ! File::deleteDirectory($stagingDirectory)) {
                throw new RuntimeException('Could not clean up the backup staging directory.');
            }
        }

        return response()->download($archivePath, basename($archivePath))->deleteFileAfterSend();
    }

    public function restoreBackup(Request $request): RedirectResponse
    {
        $request->validate([
            'backup' => ['required', 'file', 'mimes:zip', 'max:204800'],
        ]);

        $archive = new ZipArchive;
        if ($archive->open($request->file('backup')->getRealPath()) !== true) {
            return back()->withErrors(['backup' => 'The uploaded file is not a valid ZIP archive.']);
        }

        $databaseEntry = false;
        $portableDatabaseEntry = false;
        $seenEntries = [];
        $totalUncompressedBytes = 0;
        if ($archive->numFiles > 5000) {
            $archive->close();

            return back()->withErrors(['backup' => 'The archive contains too many files.']);
        }
        for ($index = 0; $index < $archive->numFiles; $index++) {
            $name = str_replace('\\', '/', $archive->getNameIndex($index));
            $details = $archive->statIndex($index);
            if (isset($seenEntries[$name])) {
                $archive->close();

                return back()->withErrors(['backup' => 'The archive contains duplicate file paths.']);
            }
            $seenEntries[$name] = true;
            $totalUncompressedBytes += $details['size'] ?? 0;
            if ($totalUncompressedBytes > 536870912) {
                $archive->close();

                return back()->withErrors(['backup' => 'The restored files exceed the 512 MB limit.']);
            }
            if (str_starts_with($name, '/') || preg_match('~(^|/)\.\.?(/|$)~', $name)) {
                $archive->close();

                return back()->withErrors(['backup' => 'The archive contains an unsafe file path.']);
            }
            if ($name === 'database/database.sqlite') {
                $databaseEntry = true;

                continue;
            }
            if ($name === 'database/content.json') {
                $portableDatabaseEntry = true;

                continue;
            }
            if (! str_starts_with($name, 'storage/app/public/')) {
                $archive->close();

                return back()->withErrors(['backup' => 'The archive contains unexpected files.']);
            }
        }

        if (! $databaseEntry && ! $portableDatabaseEntry) {
            $archive->close();

            return back()->withErrors(['backup' => 'The archive does not contain a database backup.']);
        }

        $temporaryDirectory = storage_path('app/restore/'.Str::uuid());
        if (! mkdir($temporaryDirectory, 0755, true) && ! is_dir($temporaryDirectory)) {
            $archive->close();
            throw new RuntimeException('Could not create a temporary restore directory.');
        }

        for ($index = 0; $index < $archive->numFiles; $index++) {
            $name = str_replace('\\', '/', $archive->getNameIndex($index));
            if (! str_ends_with($name, '/')) {
                $entryDetails = $archive->statIndex($index);
                $target = $temporaryDirectory.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $name);
                $parent = dirname($target);
                if (! is_dir($parent)) {
                    if (! mkdir($parent, 0755, true) && ! is_dir($parent)) {
                        $archive->close();
                        File::deleteDirectory($temporaryDirectory);
                        throw new RuntimeException('Could not create an extraction directory.');
                    }
                }
                $input = $archive->getStream($archive->getNameIndex($index));
                $output = fopen($target, 'wb');
                if (! is_resource($input) || ! is_resource($output)) {
                    if (is_resource($input)) {
                        fclose($input);
                    }
                    if (is_resource($output)) {
                        fclose($output);
                    }
                    $archive->close();
                    File::deleteDirectory($temporaryDirectory);
                    throw new RuntimeException('Could not extract the backup files.');
                }
                $copiedBytes = stream_copy_to_stream($input, $output);
                fclose($input);
                fclose($output);
                if ($copiedBytes === false || $copiedBytes !== ($entryDetails['size'] ?? null)) {
                    $archive->close();
                    File::deleteDirectory($temporaryDirectory);
                    throw new RuntimeException('Could not extract the backup files.');
                }
            }
        }
        $archive->close();

        $restoredDatabase = $temporaryDirectory.'/database/database.sqlite';
        $restoredPortableDatabase = $temporaryDirectory.'/database/content.json';
        $useSqliteFile = config('database.default') === 'sqlite' && $databaseEntry;
        $portableTables = null;
        if ($useSqliteFile) {
            $signature = is_file($restoredDatabase) ? file_get_contents($restoredDatabase, false, null, 0, 16) : false;
            if ($signature !== "SQLite format 3\0") {
                File::deleteDirectory($temporaryDirectory);

                return back()->withErrors(['backup' => 'The database file in the backup is invalid.']);
            }
        } elseif ($portableDatabaseEntry && is_file($restoredPortableDatabase)) {
            try {
                $portableData = json_decode(
                    file_get_contents($restoredPortableDatabase),
                    true,
                    flags: JSON_THROW_ON_ERROR,
                );
            } catch (\JsonException) {
                File::deleteDirectory($temporaryDirectory);

                return back()->withErrors(['backup' => 'The portable database backup is invalid.']);
            }

            if (! is_array($portableData) || ($portableData['version'] ?? null) !== 1 ||
                ! is_array($portableData['tables'] ?? null)) {
                File::deleteDirectory($temporaryDirectory);

                return back()->withErrors(['backup' => 'The portable database backup has an unsupported format.']);
            }
            $portableTables = $portableData['tables'];

            foreach (self::BACKUP_TABLES as $table) {
                if (! isset($portableTables[$table]) || ! is_array($portableTables[$table])) {
                    File::deleteDirectory($temporaryDirectory);

                    return back()->withErrors(['backup' => 'The portable database backup is incomplete.']);
                }
                foreach ($portableTables[$table] as $row) {
                    if (! is_array($row) || ! array_key_exists('id', $row)) {
                        File::deleteDirectory($temporaryDirectory);

                        return back()->withErrors(['backup' => 'The portable database backup contains invalid rows.']);
                    }
                }
            }
        } else {
            File::deleteDirectory($temporaryDirectory);

            return back()->withErrors(['backup' => 'This backup does not match the configured database driver.']);
        }

        $restoredUploads = $temporaryDirectory.'/storage/app/public';
        $publicDisk = Storage::disk('public');
        $publicDisk->delete($publicDisk->allFiles());
        if (is_dir($restoredUploads)) {
            foreach (File::allFiles($restoredUploads) as $file) {
                $relativePath = str_replace('\\', '/', $file->getRelativePathname());
                if (! $publicDisk->put($relativePath, File::get($file->getPathname()))) {
                    File::deleteDirectory($temporaryDirectory);
                    throw new RuntimeException('Could not restore the uploaded files.');
                }
            }
        }

        if ($useSqliteFile) {
            DB::purge();
            if (! copy($restoredDatabase, database_path('database.sqlite'))) {
                File::deleteDirectory($temporaryDirectory);
                throw new RuntimeException('Could not replace the SQLite database from the backup.');
            }
            DB::reconnect();
        } else {
            DB::transaction(function () use ($portableTables): void {
                foreach (self::BACKUP_TABLES as $table) {
                    DB::table($table)->delete();
                    $columns = array_flip(Schema::getColumnListing($table));
                    $rows = array_map(
                        static fn (array $row): array => array_intersect_key($row, $columns),
                        $portableTables[$table],
                    );
                    foreach (array_chunk($rows, 500) as $batch) {
                        DB::table($table)->insert($batch);
                    }
                }

                if (DB::getDriverName() === 'pgsql') {
                    foreach (self::BACKUP_TABLES as $table) {
                        DB::statement(
                            "SELECT setval(pg_get_serial_sequence(?, 'id'), COALESCE(MAX(id), 1), MAX(id) IS NOT NULL) FROM \"{$table}\"",
                            [$table],
                        );
                    }
                }
            });
        }
        File::deleteDirectory($temporaryDirectory);

        return redirect()->route('admin.dashboard')->with('success', 'Backup restored successfully.');
    }

    private function syncItems(string $modelClass, array $items): void
    {
        /** @var class-string<Model> $modelClass */
        $modelClass::query()->delete();

        foreach (array_values($items) as $position => $item) {
            foreach ($item as $key => $value) {
                if ($value === null) {
                    $item[$key] = in_array($key, ['is_president', 'external'], true) ? false : '';
                }
            }
            $modelClass::create([...$item, 'sort_order' => $position]);
        }
    }

    private function resizeImage(string $contents, string $mime, int $width, int $height): string
    {
        $source = imagecreatefromstring($contents);
        if (! $source) {
            throw new RuntimeException('The image could not be decoded.');
        }

        $scale = 2000 / max($width, $height);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        match ($mime) {
            'image/jpeg' => imagejpeg($canvas, null, 86),
            'image/png' => imagepng($canvas, null, 7),
            'image/webp' => imagewebp($canvas, null, 86),
            'image/gif' => imagegif($canvas),
        };
        $resized = ob_get_clean();
        imagedestroy($canvas);
        imagedestroy($source);

        if (! is_string($resized) || $resized === '') {
            throw new RuntimeException('The image could not be resized.');
        }

        return $resized;
    }
}
