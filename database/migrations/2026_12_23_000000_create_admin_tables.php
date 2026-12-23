<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('contents', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20)->index();
            $t->string('title', 200);
            $t->string('category', 60)->nullable();
            $t->longText('body')->nullable();
            $t->string('image')->nullable();
            $t->date('date')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('contents');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
