<?php
class ExportHelper {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    /**
     * Export data to CSV format
     */
    public function exportToCSV($data, $headers, $filename) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add headers
        fputcsv($output, $headers);
        
        // Add data rows
        foreach ($data as $row) {
            fputcsv($output, array_values($row));
        }
        
        fclose($output);
        exit();
    }
    
    /**
     * Export data to Excel format (HTML table)
     */
    public function exportToExcel($data, $headers, $filename) {
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
        
        echo '<html><head><meta charset="utf-8"></head><body>';
        echo '<table border="1">';
        
        // Headers
        echo '<tr style="background-color: #f2f2f2; font-weight: bold;">';
        foreach ($headers as $header) {
            echo '<th>' . htmlspecialchars($header) . '</th>';
        }
        echo '</tr>';
        
        // Data rows
        foreach ($data as $row) {
            echo '<tr>';
            foreach ($row as $cell) {
                echo '<td>' . htmlspecialchars($cell ?? '') . '</td>';
            }
            echo '</tr>';
        }
        
        echo '</table></body></html>';
        exit();
    }
    
    /**
     * Get test requests data
     */
    public function getTestRequestsData() {
        $query = "SELECT 
            tr.test_id as 'Test ID',
            u.full_name as 'Patient Name',
            u.email as 'Email',
            u.phone as 'Phone',
            tr.test_type as 'Test Type',
            DATE_FORMAT(tr.preferred_date, '%M %d, %Y') as 'Preferred Date',
            TIME_FORMAT(tr.preferred_time, '%h:%i %p') as 'Preferred Time',
            tr.status as 'Status',
            COALESCE(h.name, 'Not Assigned') as 'Hospital',
            DATE_FORMAT(tr.created_at, '%M %d, %Y %h:%i %p') as 'Request Date',
            COALESCE(trs.result, 'Pending') as 'Result',
            COALESCE(DATE_FORMAT(trs.tested_date, '%M %d, %Y'), '-') as 'Tested Date'
            FROM test_requests tr 
            JOIN users u ON tr.user_id = u.id 
            LEFT JOIN hospitals h ON tr.hospital_id = h.id 
            LEFT JOIN test_results trs ON tr.id = trs.test_request_id 
            ORDER BY tr.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get test results data
     */
    public function getTestResultsData() {
        $query = "SELECT 
            tr.test_id as 'Test ID',
            u.full_name as 'Patient Name',
            tr.test_type as 'Test Type',
            trs.result as 'Result',
            DATE_FORMAT(trs.tested_date, '%M %d, %Y') as 'Tested Date',
            trs.lab_technician as 'Lab Technician',
            h.name as 'Hospital',
            COALESCE(trs.notes, '-') as 'Notes'
            FROM test_results trs
            JOIN test_requests tr ON trs.test_request_id = tr.id
            JOIN users u ON tr.user_id = u.id
            LEFT JOIN hospitals h ON tr.hospital_id = h.id
            ORDER BY trs.tested_date DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get hospitals data
     */
    public function getHospitalsData() {
        $query = "SELECT 
            h.name as 'Hospital Name',
            h.address as 'Address',
            h.phone as 'Phone',
            COALESCE(h.email, '-') as 'Email',
            h.city as 'City',
            h.state as 'State',
            h.pincode as 'Pincode',
            COUNT(tr.id) as 'Total Tests',
            COUNT(CASE WHEN tr.status = 'Completed' THEN 1 END) as 'Completed Tests',
            CONCAT(ROUND(COUNT(CASE WHEN tr.status = 'Completed' THEN 1 END) * 100.0 / NULLIF(COUNT(tr.id), 0), 1), '%') as 'Completion Rate'
            FROM hospitals h 
            LEFT JOIN test_requests tr ON h.id = tr.hospital_id 
            GROUP BY h.id 
            ORDER BY h.name";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get users data (for admin export)
     */
    public function getUsersData() {
        $query = "SELECT 
            u.full_name as 'Full Name',
            u.email as 'Email',
            u.phone as 'Phone',
            u.gender as 'Gender',
            DATE_FORMAT(u.date_of_birth, '%M %d, %Y') as 'Date of Birth',
            u.address as 'Address',
            COUNT(tr.id) as 'Total Tests',
            DATE_FORMAT(u.created_at, '%M %d, %Y') as 'Registration Date'
            FROM users u
            LEFT JOIN test_requests tr ON u.id = tr.user_id
            GROUP BY u.id
            ORDER BY u.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>