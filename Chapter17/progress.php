<?php
declare(strict_types=1);

session_start(['read_and_close' => true]);   // read only, so we don't lock the session

$key  = ini_get('session.upload_progress.prefix') . 'demo';
$info = $_SESSION[$key] ?? null;

header('Content-Type: application/json');

if ($info === null || (int) $info['content_length'] === 0) {
    echo json_encode(['percent' => null]);
    exit;
}

$percent = (int) floor($info['bytes_processed'] / $info['content_length'] * 100);
echo json_encode(['percent' => $percent, 'done' => (bool) $info['done']]);