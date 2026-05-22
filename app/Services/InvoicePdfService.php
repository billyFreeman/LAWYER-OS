<?php

namespace App\Services;

use App\Models\Invoice;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;

class InvoicePdfService
{
    /**
     * Generate the mPDF instance for a given invoice.
     */
    public function generate(Invoice $invoice): Mpdf
    {
        $invoice->loadMissing(['client', 'legalCase', 'items', 'tenant', 'payments']);

        $locale = app()->getLocale(); // en | fr | ar
        $isRtl  = $locale === 'ar';

        // Load config from config/mpdf.php
        $config = config('mpdf', []);
        
        $mpdf = new Mpdf([
            'mode'             => $config['mode'] ?? 'utf-8',
            'format'           => $config['format'] ?? 'A4',
            'orientation'      => $config['orientation'] ?? 'P',
            'margin_top'       => $config['margin_top'] ?? 15,
            'margin_bottom'    => $config['margin_bottom'] ?? 15,
            'margin_left'      => $config['margin_left'] ?? 15,
            'margin_right'     => $config['margin_right'] ?? 15,
            'tempDir'          => $config['tempDir'] ?? storage_path('app/mpdf'),
            'default_font'     => $config['default_font'] ?? 'dejavusans',
            'direction'        => $isRtl ? 'rtl' : 'ltr',
        ]);

        $html = View::make('invoices.pdf', compact('invoice', 'isRtl', 'locale'))
                    ->render();

        $mpdf->WriteHTML($html);
        return $mpdf;
    }

    /**
     * Return a response to download the PDF.
     */
    public function download(Invoice $invoice): \Symfony\Component\HttpFoundation\Response
    {
        $mpdf     = $this->generate($invoice);
        $filename = $invoice->number . '.pdf';
        return response($mpdf->Output($filename, 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Return a response to stream the PDF in browser.
     */
    public function stream(Invoice $invoice): \Symfony\Component\HttpFoundation\Response
    {
        $mpdf     = $this->generate($invoice);
        $filename = $invoice->number . '.pdf';
        return response($mpdf->Output($filename, 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
