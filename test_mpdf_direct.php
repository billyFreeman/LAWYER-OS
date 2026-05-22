<?php
require __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

try {
    echo "Starting mPDF test...\n";
    $mpdf = new Mpdf([
        'tempDir' => __DIR__ . '/storage/app/mpdf'
    ]);
    $mpdf->WriteHTML('<h1>Hello Arabic: السلام عليكم</h1>');
    $mpdf->Output('test_output.pdf', 'F');
    echo "Success! PDF generated at test_output.pdf\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
