<?php

function strtotitle($title)
	// Converts $title to Title Case, and returns the result.
	{
	// Our array of 'small words' which shouldn't be capitalised if
	// they aren't the first word. Add your own words to taste.
	$smallwordsarray = array(
	'of','a','the','and','an','or','nor','but','is','if','then','else','when',
	'at','from','by','on','off','for','in','out','over','to','into','with'
	);

	// Split the string into separate words
	$words = explode(' ', $title);

	foreach ($words as $key => $word)
	{
	// If this word is the first, or it's not one of our small words, capitalise it
	// with ucwords().
	if ($key == 0 or !in_array($word, $smallwordsarray))
	$words[$key] = ucwords($word);
	}

	// Join the words back into a string
	$newtitle = implode(' ', $words);

	return $newtitle;
}

/* require_once('includes/fpdf/fpdf.php');
require_once('includes/fpdi/fpdi.php');

$pdf = new FPDI('L', 'pt');

$pdf->SetTopMargin(0);
$pdf->SetLeftMargin(0);
$pdf->SetRightMargin(0);
$pdf->SetAutoPageBreak(0);

// Copy the template from the source file
$pageCount = $pdf->setSourceFile('certificate.pdf');
$tplIdx = $pdf->importPage(1);

// Set the diemsion of the new PDF file
$pdf->addPage('L', [792, 612]);
$pdf->useTemplate($tplIdx);

// Set font
$pdf->AddFont('Roboto-Regular');
$pdf->SetFont('Roboto-Regular', '', 48);
// Set color
$pdf->SetTextColor(97, 101, 107);
// Move to 500 points from the top
$pdf->ln(500);
// Centered text
$pdf->Cell(0, 0, $name, 0, 1, 'C');

$pdf->Output('D', 'certificate.pdf'); */

	// Create an image from the PNG that I have got.
	$image = imagecreatefrompng("empty.png");
	// print_r($image);
	// exit;

	// imageAlphaBlending($image, true);
	// imageSaveAlpha($image, true);

	// Create a text colour.
	$textColour = imagecolorallocate($image, 0, 0, 0);
	// Get the font path.
	$fontPath = __DIR__ . "/font.otf";

	// Change Font case
	// echo strtotitle($name);
	// exit;
	// Get the bounding box of the text.
	$coords = imagettfbbox(90, 0, $fontPath, strtotitle($name));
	// Import the custom font from path.
	// Write text inside image.
	// Left margin should be negated with half width of the text.
	// Current text width is given by the above $coords, so divide it by 2.
	imagettftext($image, 90, 0, 1000 - ($coords[2] / 2), 700, $textColour, $fontPath, strtotitle($name));
	// Instruct the browser to read this page as image.
	header("Content-type: image/png");
	header('Content-Disposition: attachment; filename="e-certificate.png"'); // Forces the browser to download with the specified name

	// Show the image to the browser or output.
	imagepng($image);
	// Destroy the image in the memory.
	imagedestroy($image);



?>