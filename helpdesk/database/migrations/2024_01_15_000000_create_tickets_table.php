<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('ticket_number')->unique();
                $table->string('title');
                $table->text('description');
                $table->enum('priority', ['rendah', 'sedang', 'tinggi', 'kritis'])->default('sedang');
                $table->enum('status', ['inbox', 'disposisi', 'proses', 'selesai'])->default('inbox');
                $table->string('category')->nullable();
                $table->uuid('user_id');
                $table->uuid('assigned_to')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
            });
        } else {
            if (!Schema::hasColumn('tickets', 'ticket_number')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->string('ticket_number')->nullable()->unique()->after('id');
                });

                DB::statement("UPDATE tickets SET ticket_number = CONCAT('TKT-', REPLACE(id, '-', '')) WHERE ticket_number IS NULL OR ticket_number = ''");
            }

            if (!Schema::hasColumn('tickets', 'title')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->string('title')->nullable()->after('ticket_number');
                });
                DB::statement("UPDATE tickets SET title = subject WHERE title IS NULL OR title = ''");
            }

            if (!Schema::hasColumn('tickets', 'resolved_at')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->timestamp('resolved_at')->nullable()->after('assigned_to');
                });
            }

            if (Schema::hasColumn('tickets', 'category') && Schema::hasColumn('tickets', 'topic')) {
                DB::statement("UPDATE tickets SET category = topic WHERE (category IS NULL OR category = '') AND topic IS NOT NULL AND topic != ''");
            }

            if (Schema::hasColumn('tickets', 'priority')) {
                DB::statement("ALTER TABLE tickets MODIFY priority ENUM('rendah','sedang','tinggi','kritis') NOT NULL DEFAULT 'sedang'");
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
