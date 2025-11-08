<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
require_once '../includes/ExportHelper.php';

$export_type = $_GET['type'] ?? 'csv';
$data_type = $_GET['data'] ?? 'requests';

$database = new Database();
$db = $database->getConnection();
$exporter = new ExportHelper($db);

$filename = 'covid_test_' . $data_type . '_' . date('Y-m-d_H-i-s');

// Get data based on type
switch ($data_type) {
    case 'requests':
        $data = $exporter->getTestRequestsData();
        break;
        
    case 'results':
        $data = $exporter->getTestResultsData();
        break;
        
    case 'hospitals':
        $data = $exporter->getHospitalsData();
        break;
        
    case 'users':
        $data = $exporter->getUsersData();
        break;
        
    default:
        die('Invalid data type');
}

if (empty($data)) {
    die('No data available for export');
}

// Get headers from first row keys
$headers = array_keys($data[0]);

// Export based on type
if ($export_type == 'csv') {
    $exporter->exportToCSV($data, $headers, $filename);
} elseif ($export_type == 'excel') {
    $exporter->exportToExcel($data, $headers, $filename);
} else {
    die('Invalid export type');
}
?>