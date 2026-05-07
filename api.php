<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = $_GET['action'] ?? null;
$dbFile = 'db.json';
$msgsDir = 'msgs';

if ($action === 'read') {
  if (!file_exists($dbFile)) {
    $default = [
      'users' => [
        [
          'id' => 'admin001',
          'name' => 'Administrador',
          'email' => 'admin@imobiliaria.com',
          'passwordHash' => 'YWRtaW4xMjM=',
          'role' => 'admin',
          'status' => 'active',
          'createdAt' => ''
        ]
      ],
      'groups' => []
    ];
    file_put_contents($dbFile, json_encode($default, JSON_PRETTY_PRINT));
    echo json_encode($default);
  } else {
    echo file_get_contents($dbFile);
  }
}
else if ($action === 'write') {
  $data = json_decode(file_get_contents('php://input'), true);
  file_put_contents($dbFile, json_encode($data, JSON_PRETTY_PRINT));
  echo json_encode(['ok' => true]);
}
else if ($action === 'read_msgs') {
  $conv = $_GET['conv'] ?? null;
  if (!$conv) {
    echo json_encode([]);
    exit;
  }
  $file = $msgsDir . '/' . basename($conv) . '.json';
  if (!file_exists($file)) {
    echo json_encode([]);
  } else {
    echo file_get_contents($file);
  }
}
else if ($action === 'write_msgs') {
  $conv = $_GET['conv'] ?? null;
  if (!$conv) {
    echo json_encode(['ok' => false]);
    exit;
  }
  if (!is_dir($msgsDir)) {
    mkdir($msgsDir, 0755, true);
  }
  $msgs = json_decode(file_get_contents('php://input'), true);
  $file = $msgsDir . '/' . basename($conv) . '.json';
  file_put_contents($file, json_encode($msgs, JSON_PRETTY_PRINT));
  echo json_encode(['ok' => true]);
}
else if ($action === 'delete_msgs') {
  $conv = $_GET['conv'] ?? null;
  if (!$conv) {
    echo json_encode(['ok' => false]);
    exit;
  }
  $file = $msgsDir . '/' . basename($conv) . '.json';
  if (file_exists($file)) {
    unlink($file);
  }
  echo json_encode(['ok' => true]);
}
else {
  echo json_encode(['error' => 'unknown action']);
}
?>
