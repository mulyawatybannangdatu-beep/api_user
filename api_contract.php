<?php
// File: api_contract.php (Dokumentasi HTML - Versi Rapi)

$contracts = [
  [
    'Endpoint' => '/api/v1/health',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "status":"ok", "time":"2025-11-10T09:00:00+08:00" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'GET',
    'ParamsBody' => '?page=1&per_page=10',
    'Response' => '{ "data":[{...}], "meta":{...} }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'GET',
    'ParamsBody' => '-',
    'Response' => '{ "id":1, "username":"Admin", "email":"admin@gmail.com" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'POST',
    'ParamsBody' => '{ "username":"Mulyawaty", "email":"Mulyawaty@gmail.com", "password":"050525" }',
    'Response' => '{ "success":true, "message":"User berhasil ditambahkan" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'PUT',
    'ParamsBody' => '{ "username":"Mulyawaty Bannang Datu Update", "email":"Mulyawaty.bannangdatu@gmail.com" }',
    'Response' => '{ "success":true, "message":"User berhasil diupdate" }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'DELETE',
    'ParamsBody' => '-',
    'Response' => '{ "deleted":true }'
  ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contract API v1 - PHP Native</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      margin: 0;
      background-color: #F0E68C; /* Warna Khaki */
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      background-color: white;
    }
    thead th {
      background-color: #BDB76B; /* Khaki gelap */
      color: white;
      text-align: left;
      padding: 12px 15px;
      border: 1px solid #ddd;
    }
    tbody td {
      text-align: left;
      padding: 12px 15px;
      border: 1px solid #ddd;
      vertical-align: top;
      font-size: 14px;
    }
    tbody tr:nth-child(even) {
      background-color: #FFF8DC; /* Light khaki */
    }
    tbody tr:hover {
      background-color: #EEE8AA; /* Khaki terang */
    }
    pre {
      margin: 0;
      white-space: pre-wrap;
      word-wrap: break-word;
      background-color: #f5f5dc;
      padding: 5px;
      border-radius: 3px;
    }
    p.footer {
      text-align: center;
      margin-top: 30px;
      color: #555;
      font-size: 12px;
    }
    /* Style khusus untuk kolom Method agar lebih menonjol */
    td:nth-child(2) {
      font-weight: bold;
      text-transform: uppercase;
      color: #BDB76B; /* Khaki gelap */
    }
  </style>
</head>
<body>
  <h2>Contract API v1 – PHP Native</h2>
  <table>
    <thead>
      <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Params/Body</th>
        <th>Respon</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contracts as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['Endpoint']) ?></td>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><pre><?= htmlspecialchars($c['ParamsBody']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="footer">
    Versi API: v1.0.0 | Dibuat oleh <strong>Mulyawaty Bannang Datu</strong> – Pemrograman Jaringan kelas D5 © <?= date('Y') ?>
  </p>
</body>
</html>
