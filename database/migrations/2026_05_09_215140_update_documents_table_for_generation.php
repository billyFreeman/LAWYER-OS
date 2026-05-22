<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
            $table->unsignedBigInteger('case_event_id')->nullable()->after('case_id');
            
            // For immutability of generated documents
            $table->longText('rendered_content')->nullable()->after('template_id');
            $table->json('template_snapshot')->nullable()->after('rendered_content');
            $table->json('generation_metadata')->nullable()->after('template_snapshot');
        });

        // Populate existing documents with UUIDs
        $docs = DB::table('documents')->whereNull('uuid')->get();
        foreach ($docs as $doc) {
            DB::table('documents')->where('id', $doc->id)->update(['uuid' => (string) Str::uuid()]);
        }

        Schema::table('documents', function (Blueprint $table) {
            $table->unique('uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn([
                'uuid',
                'case_event_id',
                'rendered_content',
                'template_snapshot',
                'generation_metadata'
            ]);
        });
    }
};
