<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value');
            $table->timestamps();
        });

        Schema::create('executive_committee', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('');
            $table->string('role')->default('');
            $table->string('subtitle')->default('');
            $table->string('photo')->default('');
            $table->string('badge_color')->default('primary');
            $table->boolean('is_president')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('ambassadors', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('');
            $table->string('short_name')->default('');
            $table->string('host_mission')->default('');
            $table->string('host_label')->default('Host Mission');
            $table->string('badge')->default('Envoy');
            $table->string('photo')->default('');
            $table->string('role_line')->default('');
            $table->string('sub_line')->default('');
            $table->text('summary')->nullable();
            $table->string('tag')->default('');
            $table->longText('bio')->nullable();
            $table->string('full_post')->default('');
            $table->string('gradient')->default('from-afna-primary to-afna-dark');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('news_events', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('News');
            $table->string('title')->default('');
            $table->string('photo')->default('');
            $table->string('meta')->default('');
            $table->string('icon')->default('fa-newspaper');
            $table->longText('description')->nullable();
            $table->string('link_text')->default('Read more');
            $table->string('link_url')->default('#');
            $table->string('header_style')->default('primary');
            $table->boolean('external')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('image')->default('');
            $table->string('title')->default('');
            $table->string('tag')->default('');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->default('Website message');
            $table->longText('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('news_events');
        Schema::dropIfExists('ambassadors');
        Schema::dropIfExists('executive_committee');
        Schema::dropIfExists('site_settings');
    }
};
