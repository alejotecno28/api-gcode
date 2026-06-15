<?php
require 'vendor/autoload.php';

use Smalot\PdfParser\Parser;
use setasign\Fpdi\Fpdi;

$pdfFile = 'documento.pdf';

// ==========================
// 1. Obtener metadatos (Autor)
// ==========================
try {
    $parser = new Parser();
    $pdf = $parser->parseFile($pdfFile);
    $details = $pdf->getDetails();

    $autor = isset($details['Author']) ? $details['Author'] : 'Desconocido';
} catch (Exception $e) {
    $autor = 'Error al leer metadatos: ' . $e->getMessage();
}

// ==========================
// 2. Obtener ancho y alto
// ==========================
try {
    $fpdi = new Fpdi();
    $pageCount = $fpdi->setSourceFile($pdfFile);

    // Tomamos la primera página
    $templateId = $fpdi->importPage(1);
    $size = $fpdi->getTemplateSize($templateId);

    $ancho = $size['width'];   // en puntos (1 punto = 1/72 pulgadas)
    $alto  = $size['height'];
} catch (Exception $e) {
    $ancho = $alto = 'Error al leer dimensiones: ' . $e->getMessage();
}

// ==========================
// 3. Mostrar resultados
// ==========================
echo "Autor: $autor\n";
echo "Ancho: $ancho puntos\n";
echo "Alto: $alto puntos\n";