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
        // 1. Template Versioning
        if (!Schema::hasTable('document_template_versions')) {
            Schema::create('document_template_versions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('document_template_id')->constrained()->cascadeOnDelete();
                $table->integer('version');
                $table->longText('content');
                $table->json('placeholders')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('notes')->nullable();
                $table->timestamps();
                
                $table->index(['document_template_id', 'version']);
            });
        }

        Schema::table('document_templates', function (Blueprint $table) {
            if (!Schema::hasColumn('document_templates', 'current_version_id')) {
                $table->foreignId('current_version_id')->nullable()->after('version');
            }
        });

        // 2. Immutable Generated Documents
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'template_version_id')) {
                $table->foreignId('template_version_id')->nullable()->after('template_id');
            }
            if (!Schema::hasColumn('documents', 'template_snapshot')) {
                $table->longText('template_snapshot')->nullable()->after('rendered_content');
            }
            if (!Schema::hasColumn('documents', 'generated_hash')) {
                $table->string('generated_hash', 64)->nullable()->after('template_snapshot');
            }
            if (!Schema::hasColumn('documents', 'generation_metadata')) {
                $table->json('generation_metadata')->nullable()->after('generated_hash');
            }
        });

        // 3. Legal Audit Trail
        if (!Schema::hasTable('legal_audit_logs')) {
            Schema::create('legal_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('event'); // e.g., document_generated, template_edited
                $table->string('auditable_type');
                $table->unsignedBigInteger('auditable_id');
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->json('metadata')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();

                $table->index(['auditable_type', 'auditable_id']);
                $table->index(['tenant_id', 'event']);
            });
        }

        // 4. AI-Ready Clause Library
        if (!Schema::hasTable('legal_clause_library')) {
            Schema::create('legal_clause_library', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete(); // null = global
                $table->string('category')->index();
                $table->string('title');
                $table->string('language')->default('ar');
                $table->longText('content');
                $table->json('tags')->nullable();
                $table->string('jurisdiction')->default('Morocco');
                $table->json('metadata')->nullable();
                $table->boolean('is_system')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_clause_library');
        Schema::dropIfExists('legal_audit_logs');
        
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['template_version_id', 'template_snapshot', 'generated_hash', 'generation_metadata']);
        });

        Schema::table('document_templates', function (Blueprint $table) {
            $table->dropColumn('current_version_id');
        });

        Schema::dropIfExists('document_template_versions');
    }
};
