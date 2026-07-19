<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Table;
use PhpOffice\PhpSpreadsheet\Worksheet\Table\TableStyle;

$koneksi = mysqli_connect("localhost","root",
"", "db_desa");

$query = mysqli_query($koneksi, "SELECT * FROM desa");

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'ID');
$sheet->setCellValue('B1', 'Nama Desa');
$sheet->setCellValue('C1', 'Kecamatan');
$sheet->setCellValue('D1', 'Domain');
$sheet->setCellValue('E1', 'Tanggal Aktif');
$sheet->setCellValue('F1', 'Tanggal Kedaluwarsa');

$baris = 2;

while($data = mysqli_fetch_array($query)){
    $sheet->setCellValue('A'.$baris, $data['id']);
    $sheet->setCellValue('B'.$baris, $data['nama_desa']);
    $sheet->setCellValue('C'.$baris, $data['kecamatan']);
    $sheet->setCellValue('D'.$baris, $data['domain']);
    $sheet->setCellValue('E'.$baris, $data['tanggal_aktif']);
    $sheet->setCellValue('F'.$baris, $data['tanggal_kedaluwarsa']);

        $baris++;
}

foreach(range('A','F') as $columnID){
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}
$lastRow = $baris - 1;
$table = new Table('A1:F'.$lastRow, 'TabelDesa');
$tableStyle = new TableStyle();
$tableStyle->setTheme(TableStyle::TABLE_STYLE_MEDIUM2);
$tableStyle->setShowRowStripes(true);
$table->setStyle($tableStyle);
$sheet->addTable($table);

$writer = new Xlsx($spreadsheet);

header('Content-Type: Application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="data desa.xlsx"');
header('Cache-Control: Max-age=0');

$writer->save('php://output');

exit;