<?php

namespace Tests\Unit;

use App\Support\PublicImageUrl;
use App\Support\R2UploadOptions;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicImageUrlTest extends TestCase
{
    public function test_stored_public_paths_are_resolved_against_the_configured_disk(): void
    {
        $disk = \Mockery::mock();
        $disk->shouldReceive('url')
            ->once()
            ->with('images/portrait.jpg')
            ->andReturn('https://images.example.test/images/portrait.jpg');
        Storage::shouldReceive('disk')->once()->with('public')->andReturn($disk);

        $this->assertSame(
            'https://images.example.test/images/portrait.jpg',
            PublicImageUrl::fromStoredPath('/storage/images/portrait.jpg'),
        );
    }

    public function test_external_image_urls_are_preserved(): void
    {
        $this->assertSame(
            'https://images.example.test/portrait.jpg',
            PublicImageUrl::fromStoredPath('https://images.example.test/portrait.jpg'),
        );
    }

    public function test_r2_upload_options_remove_the_unsupported_acl_parameter(): void
    {
        $command = new \Aws\Command('PutObject', ['ACL' => 'private']);

        R2UploadOptions::removeUnsupportedAcl($command);

        $this->assertArrayNotHasKey('ACL', $command->toArray());
    }
}
