<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'] ?? null;

if ($action === 'save') {
    $title      = trim($input['room_title'] ?? 'غرفة معيشة 3D');
    $wallColor  = trim($input['wall_color'] ?? '#f2efe9');
    $floorColor = trim($input['floor_color'] ?? '#8c6d4f');
    $lightMode  = in_array($input['lighting_mode'] ?? 'daylight', ['daylight', 'evening', 'studio'], true) ? $input['lighting_mode'] : 'daylight';
    $sceneJson  = json_encode($input['scene'] ?? [], JSON_UNESCAPED_UNICODE);
    $budget     = (float)($input['total_budget'] ?? 0);

    $code = 'ROOM-' . random_int(310, 999);
    $ins = $pdo->prepare("INSERT INTO room_designs (user_id, design_code, room_title, wall_color, floor_color, lighting_mode, scene_json, total_budget) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $ins->execute([$userId, $code, $title, $wallColor, $floorColor, $lightMode, $sceneJson, $budget]);

    echo json_encode(['success' => true, 'design_code' => $code]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
