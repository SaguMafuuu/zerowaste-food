<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $message = escapeshellarg($data['message'] ?? '');
    
   
    $deepseekPath = 'C:\Program Files\DeepSeek\deepseek-cli.exe';
    
    
    $command = "{$deepseekPath} --prompt {$message} 2>&1";
    
   
    exec($command, $output, $returnCode);
    
    if ($returnCode === 0) {    
        $response = implode("\n", $output);
    } else {
        $response = "Error al procesar tu mensaje con el modelo local";
    }
    
    echo json_encode(['response' => $response]);
    exit;
}

echo json_encode(['error' => 'Método no permitido']);
?>