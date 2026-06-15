<?php
require 'vendor/autoload.php';

use Smalot\PdfParser\Parser;
use setasign\Fpdi\Fpdi;

// 1. EXTRACT TEXT FROM A PDF
$parser = new Parser();
$pdf    = $parser->parseFile('documento.pdf');
$text   = $pdf->getText(); 

// // 2. USE AN EXISTING PDF AS A TEMPLATE
// $pdfTemplate = new Fpdi();
// $pageCount   = $pdfTemplate->setSourceFile('template.pdf');
// $pageId      = $pdfTemplate->importPage(1);

// // 3. GENERATE THE NEW PDF
// $pdfTemplate->addPage();
// $pdfTemplate->useTemplate($pageId, 10, 10, 190);

// // Add custom text over the template
// $pdfTemplate->SetFont('Helvetica', 'B', 16);
// $pdfTemplate->SetTextColor(255, 0, 0);
// $pdfTemplate->Text(20, 20, 'CONFIRMED');

// // Save the file
// $pdfTemplate->Output('F', 'generated_doc.pdf');
