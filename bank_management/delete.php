<?php
session_start();
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);

if(!$data['ids'] || !$data['table']){
    echo json_encode(['success'=>false]);
    exit;
}

$table = $data['table'];
$ids = array_map('intval', $data['ids']);
$ids_str = implode(',', $ids);

$allowed_tables = ['users','transactions','requests'];
if(!in_array($table,$allowed_tables)){
    echo json_encode(['success'=>false]);
    exit;
}

$conn->query("DELETE FROM `$table` WHERE id IN ($ids_str)");

echo json_encode(['success'=>true]);
?>
