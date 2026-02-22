<!DOCTYPE html>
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
      font-family: 'Playfair Display', Georgia, serif;
      text-transform: uppercase;
      font-size: 30px;
      font-weight: 600;
      letter-spacing: 1px;
      color: #000;
    }

    .invoice-box {
      border: 1px solid #bbb;
      padding: 30px 40px;
      border-radius: 6px;
    }

    .header,
    .meta,
    .client-info {
      width: 100%;
      margin-bottom: 16px;
    }

    .header td,
    .meta td {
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
      margin: 20px 0;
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
      margin-top: 20px;
      font-size: 16px;
    }

    .client-info p {
      margin: 0 0 6px;
      line-height: 1.5;
    }

    .client-info strong {
      font-weight: bold;
      font-size: 17px;
    }

    table.items {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      margin-top: 20px;
      font-size: 15px;
      border-radius: 6px;
      overflow: hidden;
    }

    table.items th,
    table.items td {
      padding: 12px 10px;
      border: 1px solid #ccc;
    }

    table.items th {
      background: #f0f0f0;
      font-weight: bold;
      text-align: left;
    }

    .totals {
      margin-top: 25px;
      width: 100%;
      text-align: right;
      font-size: 16px;
    }

    .totals p {
      margin: 4px 0;
    }

    .totals strong {
      font-weight: bold;
    }

    .contact-info {
      font-size: 15px;
      color: #333;
    }

    .footer {
      text-align: center;
      font-size: 14px;
      color: #555;
      line-height: 1.6;
      margin-top: 10px;
      border-top: 1px solid #ddd;
    }
  </style>
</head>

<body>

  <div class="invoice-box">
    <!-- Header -->
    <table class="header">
      <tr>
        <td class="brand-name">Thetix Tech</td>
        <td class="right">Invoice</td>
      </tr>
    </table>

    <hr>

    <!-- Invoice Metadata -->
    <table class="meta">
      <tr>
        <td class="left">
          Invoice No: <strong><?= $invoiceNumber ?></strong>
        </td>
        <td class="right">
          Date: <strong><?= date('d M Y', strtotime($job['created_at'])) ?></strong>
        </td>
      </tr>
    </table>

    <hr>

    <!-- Client Info -->
    <div class="client-info">
      <p><strong>Invoice To:</strong></p>
      <p>
        <?= htmlspecialchars($client['name']) ?><br>
        <?= htmlspecialchars($client['email']) ?><br>
        <?= htmlspecialchars($client['phone']) ?>
      </p>
    </div>

    <hr>

    <!-- Items -->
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
        <?php $count = 1; foreach ($items as $item): ?>
        <tr>
          <td><?= $count++ ?></td>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td>Ksh <?= number_format($item['unit_price'], 2) ?></td>
          <td><?= $item['quantity'] ?></td>
          <td>Ksh <?= number_format($item['total_price'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="4" style="text-align:right;"><strong>Total:</strong></td>
          <td><strong>Ksh <?= number_format($total, 2) ?></strong></td>
        </tr>
      </tfoot>
    </table>

    <hr>

    <!-- Contact Info -->
    <div class="contact-info">
      <p><strong>Contact Us:</strong></p>
      <p>
        Thetix Tech<br>
        Phone: +254 711 318 428<br>
        Email: jmunyira1@gmail.com
      </p>
    </div>

    <!-- Footer -->
    <div class="footer">
      <p>Thank you for your business.<br>
      This is a computer-generated document. No signature is required.</p>
    </div>
  </div>

</body>
</html>
