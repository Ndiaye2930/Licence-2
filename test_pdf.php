<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'Arial');

$html = "<h1>Test PDF Sama Bus</h1><p>Ceci est un test simple.</p>";

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait');
$dompdf->render();

$dompdf->stream("test_sama_bus.pdf", ["Attachment" => true]);
