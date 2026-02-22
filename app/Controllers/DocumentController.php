<?php

namespace App\Controllers;

use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Job;
use App\Models\Client;
use App\Models\Deliverable;

class DocumentController
{

  public function quotation($job_id)
  {
    $job = Job::find($job_id);
    $client = Client::find($job['client_id']);
    $items = Deliverable::where('job_id', $job_id);
    $total = 0;
    foreach ($items as $item) {
      $total += $item['total_price'];
    }
    $companyName = "Logia Tech";
    $quotationNumber = '#QT' . date('ym', strtotime($job['created_at'])) . str_pad($job['id'], 2, '0', STR_PAD_LEFT);

    // Build items HTML
    $itemsHtml = '';
    $count = 1;
    foreach ($items as $item) {
      $itemsHtml .= '<tr>
            <td>' . $count++ . '</td>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>Ksh ' . number_format($item['unit_price'], 2) . '</td>
            <td>' . $item['quantity'] . '</td>
            <td>Ksh ' . number_format($item['total_price'], 2) . '</td>
        </tr>';
    }

    // Description section (conditionally displayed)
    $descriptionHtml = '';
    if (!empty($job['description'])) {
      $descriptionHtml = '<div class="description-section">
        <p class="description-label"><strong>Description:</strong></p>
        <p class="description-text">' . nl2br(htmlspecialchars($job['description'])) . '</p>
      </div>
      <hr>';
    }

    $html = '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Quotation</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 15px;
      color: #333;
      margin: 0;
      padding: 10px;
      background: #fff;
    }
    .brand-name {
      font-family: "Playfair Display", Georgia, serif;
      text-transform: uppercase;
      font-size: 30px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #000;
    }
    .invoice-box {
      border: 1px solid #bbb;
      padding: 25px 40px;
      border-radius: 6px;
    }
    .header, .meta, .client-info {
      width: 100%;
      margin-bottom: 10px;
    }
    .header td, .meta td {
      vertical-align: top;
    }
    .header .right {
      text-align: right;
      font-size: 26px;
      text-transform: uppercase;
      font-weight: bold;
      color: #000;
    }
    hr {
      border: none;
      border-top: 1px solid #aaa;
      margin: 12px 0;
    }
    .meta td {
      font-size: 16px;
      color: #444;
    }
    .meta strong {
      font-weight: bold;
      color: #000;
      font-size: 16px;
    }
    .meta .right {
      text-align: right;
    }
    .client-info {
      margin-top: 12px;
      font-size: 16px;
    }
    .client-info p {
      margin: 0 0 5px;
      line-height: 1.4;
    }
    .client-info strong {
      font-weight: bold;
      font-size: 17px;
    }
    .description-section {
      margin: 12px 0;
      font-size: 15px;
      background: #f5f5f5;
      padding: 12px 15px;
      border-left: 4px solid #333;
      border-radius: 2px;
    }
    .description-label {
      margin: 0 0 6px;
      font-size: 16px;
    }
    .description-text {
      margin: 0;
      color: #2a2a2a;
      line-height: 1.6;
    }
    table.items {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin-top: 12px;
      font-size: 15px;
      border-radius: 6px;
      overflow: hidden;
    }
    table.items th, table.items td {
      padding: 10px;
      border: 1px solid #ccc;
    }
    table.items th {
      background: #f0f0f0;
      font-weight: bold;
      text-align: left;
    }
    .contact-info {
      font-size: 15px;
      color: #333;
      margin-top: 12px;
    }
    .contact-info p {
      margin: 0 0 5px;
      line-height: 1.4;
    }
    .footer {
      text-align: center;
      font-size: 14px;
      color: #555;
      line-height: 1.5;
      margin-top: 8px;
      padding-top: 8px;
      border-top: 1px solid #ddd;
    }
  </style>
</head>
<body>
  <div class="invoice-box">
    <table class="header">
      <tr>
        <td class="brand-name"> ' . $companyName . '</td>
        <td class="right">Quotation</td>
      </tr>
    </table>
    <hr>
    <table class="meta">
      <tr>
        <td class="left">Quotation No: <strong>' . $quotationNumber . '</strong></td>
        <td class="right">Date: <strong>' . date('d M Y', strtotime($job['created_at'])) . '</strong></td>
      </tr>
    </table>
    <hr>
    <div class="client-info">
      <p><strong>Quotation To:</strong></p>
      <p>
        ' . htmlspecialchars($client['name']) . '<br>
        ' . htmlspecialchars($client['email']) . '<br>
        ' . htmlspecialchars($client['phone']) . '
      </p>
    </div>
    <hr>
    ' . $descriptionHtml . '
    <table class="items">
      <thead>
        <tr>
          <th>#</th>
          <th>Item</th>
          <th>Unit Price</th>
          <th>Qty</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        ' . $itemsHtml . '
      </tbody>
      <tfoot>
        <tr>
          <td colspan="4" style="text-align:right;"><strong>Total:</strong></td>
          <td><strong>Ksh ' . number_format($total, 2) . '</strong></td>
        </tr>
      </tfoot>
    </table>
    <hr>
    <div class="contact-info">
      <p><strong>Contact Us:</strong></p>
      <p>
        ' . $companyName . '<br>
        Phone: +254 711 318 428<br>
        Email: jmunyira1@gmail.com
      </p>
    </div>
    <div class="footer">
      <p>Thank you for your business.<br>
      This is a computer-generated document. No signature is required.</p>
    </div>
  </div>
</body>
</html>';

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('debugKeepTemp', true);

    $dompdf = new Dompdf($options);

    try {
      $dompdf->loadHtml($html);
      $dompdf->setPaper('A4', 'portrait');
      $dompdf->render();

      // Check if PDF was generated
      $output = $dompdf->output();
      if (empty($output)) {
        die('PDF generation failed - output is empty');
      }

      $dompdf->stream('quotation-' . $job_id . '.pdf', ['Attachment' => false]);
    } catch (\Exception $e) {
      die('PDF Error: ' . $e->getMessage());
    }

    exit;
  }



  public function invoice($job_id)
  {
    $job = Job::find($job_id);
    $client = Client::find($job['client_id']);
    $items = Deliverable::where('job_id', $job_id);
    $total = 0;
    foreach ($items as $item) {
      $total += $item['total_price'];
    }
    $companyName = "Logia Tech";
    $invoiceNumber = '#INV' . date('ym', strtotime($job['created_at'])) . str_pad($job['id'], 2, '0', STR_PAD_LEFT);

    // Build items HTML
    $itemsHtml = '';
    $count = 1;
    foreach ($items as $item) {
      $itemsHtml .= '<tr>
            <td>' . $count++ . '</td>
            <td>' . htmlspecialchars($item['name']) . '</td>
            <td>Ksh ' . number_format($item['unit_price'], 2) . '</td>
            <td>' . $item['quantity'] . '</td>
            <td>Ksh ' . number_format($item['total_price'], 2) . '</td>
        </tr>';
    }

    // Description section (conditionally displayed)
    $descriptionHtml = '';
    if (!empty($job['description'])) {
      $descriptionHtml = '<div class="description-section">
        <p class="description-label"><strong>Description:</strong></p>
        <p class="description-text">' . nl2br(htmlspecialchars($job['description'])) . '</p>
      </div>
      <hr>';
    }

    $html = '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Invoice</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 15px;
      color: #333;
      margin: 0;
      padding: 10px;
      background: #fff;
    }
    .brand-name {
      font-family: "Playfair Display", Georgia, serif;
      text-transform: uppercase;
      font-size: 30px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #000;
    }
    .invoice-box {
      border: 1px solid #bbb;
      padding: 25px 40px;
      border-radius: 6px;
    }
    .header, .meta, .client-info {
      width: 100%;
      margin-bottom: 10px;
    }
    .header td, .meta td {
      vertical-align: top;
    }
    .header .right {
      text-align: right;
      font-size: 26px;
      text-transform: uppercase;
      font-weight: bold;
      color: #000;
    }
    hr {
      border: none;
      border-top: 1px solid #aaa;
      margin: 12px 0;
    }
    .meta td {
      font-size: 16px;
      color: #444;
    }
    .meta strong {
      font-weight: bold;
      color: #000;
      font-size: 16px;
    }
    .meta .right {
      text-align: right;
    }
    .client-info {
      margin-top: 12px;
      font-size: 16px;
    }
    .client-info p {
      margin: 0 0 5px;
      line-height: 1.4;
    }
    .client-info strong {
      font-weight: bold;
      font-size: 17px;
    }
    .description-section {
      margin: 12px 0;
      font-size: 15px;
      background: #f5f5f5;
      padding: 12px 15px;
      border-left: 4px solid #333;
      border-radius: 2px;
    }
    .description-label {
      margin: 0 0 6px;
      font-size: 16px;
    }
    .description-text {
      margin: 0;
      color: #2a2a2a;
      line-height: 1.6;
    }
    table.items {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin-top: 12px;
      font-size: 15px;
      border-radius: 6px;
      overflow: hidden;
    }
    table.items th, table.items td {
      padding: 10px;
      border: 1px solid #ccc;
    }
    table.items th {
      background: #f0f0f0;
      font-weight: bold;
      text-align: left;
    }
    .contact-info {
      font-size: 15px;
      color: #333;
      margin-top: 12px;
    }
    .contact-info p {
      margin: 0 0 5px;
      line-height: 1.4;
    }
    .footer {
      text-align: center;
      font-size: 14px;
      color: #555;
      line-height: 1.5;
      margin-top: 8px;
      padding-top: 8px;
      border-top: 1px solid #ddd;
    }
  </style>
</head>
<body>
  <div class="invoice-box">
    <table class="header">
      <tr>
        <td class="brand-name"> ' . $companyName . '</td>
        <td class="right">Invoice</td>
      </tr>
    </table>
    <hr>
    <table class="meta">
      <tr>
        <td class="left">Invoice No: <strong>' . $invoiceNumber . '</strong></td>
        <td class="right">Date: <strong>' . date('d M Y', strtotime($job['created_at'])) . '</strong></td>
      </tr>
    </table>
    <hr>
    <div class="client-info">
      <p><strong>Invoice To:</strong></p>
      <p>
        ' . htmlspecialchars($client['name']) . '<br>
        ' . htmlspecialchars($client['email']) . '<br>
        ' . htmlspecialchars($client['phone']) . '
      </p>
    </div>
    <hr>
    ' . $descriptionHtml . '
    <table class="items">
      <thead>
        <tr>
          <th>#</th>
          <th>Item</th>
          <th>Unit Price</th>
          <th>Qty</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        ' . $itemsHtml . '
      </tbody>
      <tfoot>
        <tr>
          <td colspan="4" style="text-align:right;"><strong>Total:</strong></td>
          <td><strong>Ksh ' . number_format($total, 2) . '</strong></td>
        </tr>
      </tfoot>
    </table>
    <hr>
    <div class="contact-info">
      <p><strong>Contact Us:</strong></p>
      <p>
        ' . $companyName . '<br>
        Phone: +254 711 318 428<br>
        Email: jmunyira1@gmail.com
      </p>
    </div>
    <div class="footer">
      <p>Thank you for your business.<br>
      This is a computer-generated document. No signature is required.</p>
    </div>
  </div>
</body>
</html>';

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('debugKeepTemp', true);

    $dompdf = new Dompdf($options);

    try {
      $dompdf->loadHtml($html);
      $dompdf->setPaper('A4', 'portrait');
      $dompdf->render();

      // Check if PDF was generated
      $output = $dompdf->output();
      if (empty($output)) {
        die('PDF generation failed - output is empty');
      }

      $dompdf->stream('invoice-' . $job_id . '.pdf', ['Attachment' => false]);
    } catch (\Exception $e) {
      die('PDF Error: ' . $e->getMessage());
    }

    exit;
  }
 public function receipt($job_id)
{
    // Clear any output buffers and disable error output
    while (ob_get_level()) {
        ob_end_clean();
    }
    ob_start();
    
    try {
        $job = Job::find($job_id);
        $client = Client::find($job['client_id']);
        $items = Deliverable::where('job_id', $job_id);
        
        $total = 0;
        foreach ($items as $item) {
            $total += $item['total_price'];
        }
        
        $companyName = "Logia Tech";
        $receiptNumber = '#REC' . date('ym', strtotime($job['created_at'])) . str_pad($job['id'], 2, '0', STR_PAD_LEFT);

        // Image settings (60mm = ~227 pixels at 96 DPI)
        $width = 227;
        $padding = 10;
        
        // Calculate height dynamically
        $estimatedHeight = 100; // Header
        $estimatedHeight += 80; // Company + receipt title + paid stamp
        $estimatedHeight += 40; // Receipt number and date
        $estimatedHeight += 60; // Client info
        $estimatedHeight += (!empty($job['description']) ? 50 : 0);
        $estimatedHeight += 30; // Table header
        $estimatedHeight += count($items) * 35; // Items
        $estimatedHeight += 50; // Total
        $estimatedHeight += 80; // Footer
        $estimatedHeight += 50; // Padding
        
        // Create image
        $image = imagecreatetruecolor($width, $estimatedHeight);
        
        // Colors
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Fill background
        imagefill($image, 0, 0, $white);
        
        $y = $padding;
        
        // Company name (large, bold, centered)
        $companyWidth = imagefontwidth(5) * strlen($companyName);
        $companyX = ($width - $companyWidth) / 2;
        imagestring($image, 5, $companyX, $y, $companyName, $black);
        $y += imagefontheight(5) + 5;
        
        // Receipt title (centered)
        $titleText = 'RECEIPT';
        $titleWidth = imagefontwidth(5) * strlen($titleText);
        $titleX = ($width - $titleWidth) / 2;
        imagestring($image, 5, $titleX, $y, $titleText, $black);
        $y += imagefontheight(5) + 5;
        
        // Paid stamp (centered box)
        $stampText = 'PAID';
        $stampWidth = imagefontwidth(4) * strlen($stampText);
        $stampX = ($width - $stampWidth) / 2 - 15;
        $stampY = $y;
        imagerectangle($image, $stampX, $stampY, $stampX + $stampWidth + 30, $stampY + 25, $black);
        imagestring($image, 4, $stampX + 15, $stampY + 5, $stampText, $black);
        $y += 30;
        
        // Divider line
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 5;
        
        // Receipt number
        imagestring($image, 3, $padding, $y, 'Receipt No: ' . $receiptNumber, $black);
        $y += imagefontheight(3) + 2;
        
        // Date
        imagestring($image, 3, $padding, $y, 'Date: ' . date('d M Y', strtotime($job['created_at'])), $black);
        $y += imagefontheight(3) + 5;
        
        // Divider line
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 5;
        
        // Client info header
        imagestring($image, 4, $padding, $y, 'Received From:', $black);
        $y += imagefontheight(4) + 2;
        
        // Client details
        imagestring($image, 3, $padding, $y, $client['name'], $black);
        $y += imagefontheight(3) + 2;
        
        imagestring($image, 2, $padding, $y, $client['email'], $black);
        $y += imagefontheight(2) + 2;
        
        imagestring($image, 2, $padding, $y, $client['phone'], $black);
        $y += imagefontheight(2) + 5;
        
        // Divider line
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 5;
        
        // Description (if exists)
        if (!empty($job['description'])) {
            $descLines = explode("\n", wordwrap($job['description'], 30, "\n"));
            foreach ($descLines as $line) {
                imagestring($image, 2, $padding, $y, $line, $black);
                $y += imagefontheight(2) + 2;
            }
            $y += 3;
            imageline($image, $padding, $y, $width - $padding, $y, $black);
            $y += 5;
        }
        
        // Items table header
        imagestring($image, 3, $padding, $y, '#  Item', $black);
        imagestring($image, 3, $width - $padding - 70, $y, 'Qty  Total', $black);
        $y += imagefontheight(3) + 2;
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 5;
        
        // Items
        $count = 1;
        foreach ($items as $item) {
            $itemName = $item['name'];
            if (strlen($itemName) > 15) {
                $itemName = substr($itemName, 0, 12) . '...';
            }
            
            imagestring($image, 2, $padding, $y, $count . '. ' . $itemName, $black);
            $y += imagefontheight(2) + 2;
            
            $qtyTotal = $item['quantity'] . ' x ' . number_format($item['total_price'], 0);
            imagestring($image, 2, $padding + 10, $y, $qtyTotal, $black);
            $y += imagefontheight(2) + 3;
            
            $count++;
        }
        
        // Divider
        $y += 2;
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 5;
        
        // Total (bold)
        imagestring($image, 4, $padding, $y, 'TOTAL PAID:', $black);
        $y += imagefontheight(4) + 2;
        imagestring($image, 4, $padding, $y, 'Ksh ' . number_format($total, 2), $black);
        $y += imagefontheight(4) + 5;
        
        // Divider
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 8;
        
        // Contact info (centered)
        $contactLines = [
            $companyName,
            'Phone: +254 711 318 428',
            'jmunyira1@gmail.com'
        ];
        
        foreach ($contactLines as $line) {
            $lineWidth = imagefontwidth(2) * strlen($line);
            $lineX = ($width - $lineWidth) / 2;
            imagestring($image, 2, $lineX, $y, $line, $black);
            $y += imagefontheight(2) + 2;
        }
        
        $y += 5;
        imageline($image, $padding, $y, $width - $padding, $y, $black);
        $y += 5;
        
        // Footer (centered)
        $footer1 = 'Thank you for your business!';
        $footer1Width = imagefontwidth(2) * strlen($footer1);
        $footer1X = ($width - $footer1Width) / 2;
        imagestring($image, 2, $footer1X, $y, $footer1, $black);
        $y += imagefontheight(2) + 2;
        
        $footer2 = 'Computer-generated receipt';
        $footer2Width = imagefontwidth(1) * strlen($footer2);
        $footer2X = ($width - $footer2Width) / 2;
        imagestring($image, 1, $footer2X, $y, $footer2, $black);
        $y += imagefontheight(1) + $padding;
        
        // Crop to actual height
        $finalHeight = $y;
        $finalImage = imagecreatetruecolor($width, $finalHeight);
        $finalWhite = imagecolorallocate($finalImage, 255, 255, 255);
        imagefill($finalImage, 0, 0, $finalWhite);
        imagecopy($finalImage, $image, 0, 0, 0, 0, $width, $finalHeight);
        
        // Clear any output
        ob_end_clean();
        
        // Output image headers and data
        header('Content-Type: image/png');
        header('Content-Disposition: inline; filename="receipt-' . $job_id . '.png"');
        imagepng($finalImage);
        
        // Clean up
        imagedestroy($image);
        imagedestroy($finalImage);
        
    } catch (\Exception $e) {
        ob_end_clean();
        die('Error generating receipt: ' . $e->getMessage());
    }
    
    exit;
}
}
