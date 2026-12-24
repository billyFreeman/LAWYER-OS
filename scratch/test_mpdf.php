<?php
require __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

try {
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'autoArabic' => true,
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
    ]);

    $html = '<div dir="rtl" style="font-family: sans-serif;">مرحباً بكم في المغرب</div>';
    $mpdf->WriteHTML($html);
    $mpdf->Output('test_arabic.pdf', 'F');
    echo "Success: test_arabic.pdf created";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
