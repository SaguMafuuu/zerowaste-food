<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

include 'bd_pdo.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true);
$ingredientes = $data['ingredientes'] ?? [];

if (!$ingredientes || !isset($_SESSION['id_usuario'])) {
    echo json_encode(['error' => 'Faltan ingredientes o sesión no iniciada.']);
    exit;
}

$id_user = $_SESSION['id_usuario'];
$ingredientes_str = implode(', ', $ingredientes);

$prompt_nombre = "Dame un nombre (solo el nombre no la descripcion) creativo para una receta con los siguientes ingredientes: $ingredientes_str";
$nombre = obtenerRespuestaLLM($prompt_nombre);


$prompt_receta = "Haz una receta con los siguientes ingredientes considerando que tienes una alacena llena de condimentos y cosas para preparar: $ingredientes_str";
$receta = obtenerRespuestaLLM($prompt_receta);


$stmt = $pdo->prepare('INSERT INTO public."Recetas" (nombre, descripcion, id_user) VALUES (?, ?, ?)');
$stmt->execute([$nombre, $receta, $id_user]);

echo json_encode([
    'nombre' => $nombre,
    'receta' => $receta
]);

function obtenerRespuestaLLM($prompt) {
    $ch = curl_init('http://localhost:11434/api/generate');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'model' => 'deepseek-llm:7b-chat',
        'prompt' => $prompt,
        'stream' => false
    ]));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return 'Error: ' . curl_error($ch);
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if (!is_array($result)) {
        return 'Error: respuesta inválida del modelo: ' . $response;
    }

    return $result['response'] ?? 'Sin respuesta';
}
