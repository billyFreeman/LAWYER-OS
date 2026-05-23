<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Config;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Document;
use App\Models\Expense;
use App\Services\Upload\UploadService;
use App\Jobs\Documents\DocumentProcessingPipelineJob;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\DB;

class UploadNormalizationTest extends TestCase
{
    protected Tenant $tenantA;
    protected Tenant $tenantB;
    protected User $userA;
    protected User $userB;

    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.sqlite.database' => database_path('database.sqlite')]);
        DB::purge('sqlite');
        DB::reconnect('sqlite');
        DB::beginTransaction();

        $this->tenantA = Tenant::create(['name' => 'Tenant A']);
        $this->tenantB = Tenant::create(['name' => 'Tenant B']);

        $this->userA = User::create(['tenant_id' => $this->tenantA->id, 'name' => 'User A', 'email' => 'a@example.test', 'password' => bcrypt('pass')]);
        $this->userB = User::create(['tenant_id' => $this->tenantB->id, 'name' => 'User B', 'email' => 'b@example.test', 'password' => bcrypt('pass')]);

        app()->instance('tenant_id', $this->tenantA->id);
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    public function test_cross_tenant_downloads_are_blocked(): void
    {
        Storage::fake('local');
        Config::set('storage.disks.documents', 'local');

        $upload = app(UploadService::class);
        $path = $upload->storeRaw('hello world', 'documents', 'txt', $this->tenantA->id);

        $document = Document::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'sample.txt',
            'original_name' => 'sample.txt',
            'file_path' => $path,
            'storage_path' => $path,
            'mime_type' => 'text/plain',
            'size' => 11,
        ]);

        // Acting as userB (other tenant). Set tenant context to tenantB so middleware resolves properly.
        app()->instance('tenant_id', $this->tenantB->id);
        $this->actingAs($this->userB);

        $response = $this->get('/en/documents/' . $document->id . '/download');
        $this->assertTrue(in_array($response->status(), [403, 404, 302]));
    }

    public function test_oversized_raw_upload_rejected(): void
    {
        Config::set('upload-security.max_size_kb', 1); // 1 KB max
        $this->expectException(\RuntimeException::class);

        $upload = app(UploadService::class);
        $big = Str::random(2048); // ~2KB
        $upload->storeRaw($big, 'documents', 'txt', $this->tenantA->id);
    }

    public function test_store_uploaded_file_generates_tenant_scoped_path(): void
    {
        Storage::fake('local');
        Config::set('storage.disks.documents', 'local');

        $upload = app(UploadService::class);
        $file = UploadedFile::fake()->image('avatar.png');
        $path = $upload->storeUploadedFile($file, 'documents', $this->tenantA->id);

        $this->assertStringContainsString("tenants/{$this->tenantA->id}/documents/", $path);
        $this->assertTrue(Storage::disk('local')->exists($path));
    }

    public function test_store_raw_rejects_blocked_extensions(): void
    {
        Config::set('upload-security.blocked_extensions', ['php']);
        $this->expectException(\RuntimeException::class);

        $upload = app(UploadService::class);
        $upload->storeRaw('malicious content', 'documents', 'php', $this->tenantA->id);
    }

    public function test_store_from_local_path_rejects_override_filename_path_traversal(): void
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'upload_test_');
        file_put_contents($tempFile, 'test content');

        $upload = app(UploadService::class);

        $this->expectException(\RuntimeException::class);
        $upload->storeFromLocalPath($tempFile, 'documents', $this->tenantA->id, '../../shell.php');

        @unlink($tempFile);
    }

    public function test_expense_receipt_upload_and_delete_uses_upload_service(): void
    {
        Storage::fake('local');
        Config::set('storage.disks.private', 'local');

        $file = UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf');
        $service = app(\App\Services\ExpenseService::class);

        $path = $service->uploadReceipt($file, $this->tenantA->id);
        $this->assertStringContainsString("tenants/{$this->tenantA->id}/private/", $path);
        $this->assertTrue(Storage::disk('local')->exists($path));

        $expense = Expense::create([
            'tenant_id' => $this->tenantA->id,
            'title' => 'Test Expense',
            'amount' => 42.50,
            'description' => 'Test receipt',
            'expense_date' => now()->toDateString(),
            'status' => 'pending',
            'receipt_path' => $path,
        ]);

        $service->deleteReceipt($expense);
        $this->assertDatabaseHas('expenses', ['id' => $expense->id, 'receipt_path' => null]);
        $this->assertFalse(Storage::disk('local')->exists($path));
    }

    public function test_signed_url_expiry_and_tamper(): void
    {
        Storage::fake('local');
        $upload = app(UploadService::class);
        $path = $upload->storeRaw('signed content', 'documents', 'pdf', $this->tenantA->id);

        $document = Document::create([
            'tenant_id' => $this->tenantA->id,
            'name' => 'sample.pdf',
            'file_path' => $path,
            'storage_path' => $path,
            'mime_type' => 'application/pdf',
            'size' => 10,
        ]);

        $service = app(\App\Services\DocumentUrlService::class);
        app()->instance('tenant_id', $this->tenantA->id);
        $this->actingAs($this->userA);

        $signed = $service->accessUrl($document, -1); // already expired

        $response = $this->get($signed);
        $this->assertTrue(in_array($response->status(), [403, 302, 404]));

        // Create a valid one and tamper with parameter
        $valid = $service->accessUrl($document, 15);
        $tampered = $valid . '&document=999999';
        $response2 = $this->get($tampered);
        $this->assertTrue(in_array($response2->status(), [403, 302, 404]));
    }

    public function test_storage_resolver_mapping_changes_with_config(): void
    {
        Config::set('storage.disks.documents', 'local');
        $resolver = new \App\Services\Storage\StorageResolverService();
        $this->assertEquals('local', $resolver->resolve('documents'));

        Config::set('storage.disks.documents', 'public');
        $resolver2 = new \App\Services\Storage\StorageResolverService();
        $this->assertEquals('public', $resolver2->resolve('documents'));
    }

    public function test_document_store_dispatches_processing_pipeline(): void
    {
        Queue::fake();
        Storage::fake('local');
        Config::set('storage.disks.documents', 'local');

        // Use the DocumentService directly to avoid web middleware during this unit-style test
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');

        // Create a client and case for the document
        $client = \App\Models\Client::create(['name' => 'TC Client', 'tenant_id' => $this->tenantA->id]);
        $case = \App\Models\LegalCase::create(['title' => 'Test Case', 'status' => 'open', 'client_id' => $client->id, 'tenant_id' => $this->tenantA->id]);

        $service = app(\App\Services\DocumentService::class);
        $document = $service->store([
            'file' => $file,
            'case_id' => $case->id,
            'name' => 'Uploaded Doc',
            'is_generated' => false,
        ]);

        $this->assertDatabaseHas('documents', ['tenant_id' => $this->tenantA->id, 'name' => 'Uploaded Doc']);
        Queue::assertPushed(DocumentProcessingPipelineJob::class);
    }
}
