<?php
require 'vendor/autoload.php'; 
include 'bd_pdo.php';
session_start();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$idUsuario = $_SESSION['id_usuario'];

try {
    $stmt = $pdo->prepare("SELECT * FROM reporte_alimentos_usuario_v2(:id_usuario)");
    $stmt->bindParam(':id_usuario', $idUsuario, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$data) {
        die("No se encontraron datos.");
    }

    
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle("Reporte Alimentos");

    
    $headers = array_keys($data[0]);
    $columnIndex = 1;
    foreach ($headers as $header) {
        $cell = $sheet->getCellByColumnAndRow($columnIndex, 1);
        $cell->setValue(str_replace('_', ' ', strtoupper($header)));
        $columnIndex++;
    }

    
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['argb' => Color::COLOR_WHITE]],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4F81BD']],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ];
    $sheet->getStyle('A1:' . $sheet->getCellByColumnAndRow(count($headers), 1)->getCoordinate())->applyFromArray($headerStyle);

    
    $row = 2;
    foreach ($data as $record) {
        $col = 1;
        foreach ($record as $value) {
            $sheet->setCellValueByColumnAndRow($col, $row, $value);
            $col++;
        }
        $row++;
    }

    
    foreach (range(1, count($headers)) as $colIndex) {
        $sheet->getColumnDimensionByColumn($colIndex)->setAutoSize(true);
    }

   
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="reporte_alimentos.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;

} catch (PDOException $e) {
    echo "Error al generar el reporte: " . $e->getMessage();
}
