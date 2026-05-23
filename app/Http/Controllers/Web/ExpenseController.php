<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function __construct(private readonly ExpenseService $service) {}

    /**
     * Serve a receipt file from the private disk.
     * Authorization is enforced via policy before streaming.
     * Returns a streamed download — never exposes the raw storage path.
     */
    public function downloadReceipt(string $locale, Expense $expense): Response
    {
        Gate::authorize('downloadReceipt', $expense);

        abort_unless($expense->hasReceipt(), 404, __('expenses.receipt.not_found'));

        $upload = app(\App\Services\Upload\UploadService::class);

        abort_unless(
            $upload->existsOnAny($expense->receipt_path),
            404,
            __('expenses.receipt.file_missing')
        );

        $filename  = basename($expense->receipt_path);
        $mimeType  = $upload->mimeTypeOnAny($expense->receipt_path) ?? 'application/octet-stream';
        $content   = $upload->getOnAny($expense->receipt_path);

        return response($content, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => "inline; filename=\"{$filename}\"",
            'Cache-Control'       => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
