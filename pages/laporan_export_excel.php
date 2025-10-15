<?php
require_once '../config.php';
require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Ambil dan amankan parameter filter
$tanggal_mulai = $_GET['tanggal_mulai'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');
$rekanan_id = $_GET['rekanan_id'] ?? '';
$jenis_pajak = $_GET['jenis_pajak'] ?? '';

// Bangun query SQL (sama seperti di laporan_hasil.php)
// ... (salin blok query SQL dari laporan_hasil.php ke sini) ...
$sql = "SELECT t.*, r.nama_perusahaan FROM transaksi t JOIN rekanan r ON t.rekanan_id = r.id WHERE (t.tanggal_transaksi BETWEEN ? AND ?)";
$params = [$tanggal_mulai, $tanggal_akhir];
$types = "ss";
if (!empty($rekanan_id)) { $sql .= " AND t.rekanan_id = ?"; $params[] = $rekanan_id; $types .= "i"; }
if (!empty($jenis_pajak)) { $sql .= " AND t.klasifikasi_pajak LIKE ?"; $params[] = '%' . $jenis_pajak . '%'; $types .= "s"; }
$sql .= " ORDER BY t.tanggal_transaksi ASC";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);


// Mulai membuat file Excel
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Judul Laporan
$sheet->mergeCells('A1:F1');
$sheet->setCellValue('A1', 'LAPORAN TRANSAKSI PAJAK');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->mergeCells('A2:F2');
$sheet->setCellValue('A2', 'Periode: ' . date('d M Y', strtotime($tanggal_mulai)) . ' - ' . date('d M Y', strtotime($tanggal_akhir)));
$sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getRowDimension(1)->setRowHeight(20);

// Header Tabel
$sheet->setCellValue('A4', 'No');
$sheet->setCellValue('B4', 'Tanggal');
$sheet->setCellValue('C4', 'Uraian');
$sheet->setCellValue('D4', 'Rekanan');
$sheet->setCellValue('E4', 'Klasifikasi Pajak');
$sheet->setCellValue('F4', 'Nilai Transaksi');
$sheet->getStyle('A4:F4')->getFont()->setBold(true);

// Isi Data
$row_num = 5;
$no = 1;
$total = 0;
while($row = mysqli_fetch_assoc($result)){
    $sheet->setCellValue('A' . $row_num, $no++);
    $sheet->setCellValue('B' . $row_num, date('d/m/Y', strtotime($row['tanggal_transaksi'])));
    $sheet->setCellValue('C' . $row_num, $row['uraian']);
    $sheet->setCellValue('D' . $row_num, $row['nama_perusahaan']);
    $sheet->setCellValue('E' . $row_num, $row['klasifikasi_pajak']);
    $sheet->setCellValue('F' . $row_num, $row['nilai_transaksi']);
    $sheet->getStyle('F' . $row_num)->getNumberFormat()->setFormatCode('#,##0');
    $total += $row['nilai_transaksi'];
    $row_num++;
}

// Total
$sheet->mergeCells('A'.$row_num.':E'.$row_num);
$sheet->setCellValue('A'.$row_num, 'Total');
$sheet->setCellValue('F'.$row_num, $total);
$sheet->getStyle('A'.$row_num.':F'.$row_num)->getFont()->setBold(true);
$sheet->getStyle('F'.$row_num)->getNumberFormat()->setFormatCode('#,##0');

// Atur lebar kolom
$sheet->getColumnDimension('B')->setAutoSize(true);
$sheet->getColumnDimension('C')->setWidth(50);
$sheet->getColumnDimension('D')->setAutoSize(true);
$sheet->getColumnDimension('E')->setAutoSize(true);
$sheet->getColumnDimension('F')->setAutoSize(true);

// Atur nama file dan header untuk download
$filename = 'Laporan_Pajak_' . date('Y-m-d') . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>