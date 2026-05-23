<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'storage_disk')) {
                $table->string('storage_disk')->nullable()->after('file_path');
            }
            if (!Schema::hasColumn('documents', 'storage_path')) {
                $table->string('storage_path')->nullable()->after('storage_disk');
            }
            if (!Schema::hasColumn('documents', 'original_filename')) {
                $table->string('original_filename')->nullable()->after('storage_path');
            }
            if (!Schema::hasColumn('documents', 'mime_type')) {
                $table->string('mime_type')->nullable()->after('original_filename');
            }
            if (!Schema::hasColumn('documents', 'extension')) {
                $table->string('extension', 20)->nullable()->after('mime_type');
            }
            if (!Schema::hasColumn('documents', 'checksum')) {
                $table->string('checksum', 128)->nullable()->after('extension');
            }
            if (!Schema::hasColumn('documents', 'visibility')) {
                $table->string('visibility')->nullable()->default('private')->after('checksum');
            }
            if (!Schema::hasColumn('documents', 'storage_provider')) {
                $table->string('storage_provider')->nullable()->after('visibility');
            }
            if (!Schema::hasColumn('documents', 'storage_status')) {
                $table->string('storage_status')->nullable()->default('uploaded')->after('storage_provider');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // safe rollback: only drop columns if they exist
            foreach ([
                'storage_disk', 'storage_path', 'original_filename', 'mime_type',
                'extension', 'checksum', 'visibility', 'storage_provider', 'storage_status'
            ] as $col) {
                if (Schema::hasColumn('documents', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
