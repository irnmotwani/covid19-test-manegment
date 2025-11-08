<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$request_id = $_GET['request_id'] ?? 0;

// Get test request details
$request_query = "SELECT tr.*, u.full_name, u.email 
                  FROM test_requests tr 
                  JOIN users u ON tr.user_id = u.id 
                  WHERE tr.id = :id";
$request_stmt = $db->prepare($request_query);
$request_stmt->bindParam(':id', $request_id);
$request_stmt->execute();
$request = $request_stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    header("Location: test-requests.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $result = $_POST['result'];
    $tested_date = $_POST['tested_date'];
    $lab_technician = $_POST['lab_technician'];
    $notes = $_POST['notes'];
    
    // Handle file upload
    $report_file = null;
    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] == 0) {
        $upload_dir = '../uploads/reports/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_extension = pathinfo($_FILES['report_file']['name'], PATHINFO_EXTENSION);
        $report_file = $request['test_id'] . '_report.' . $file_extension;
        $upload_path = $upload_dir . $report_file;
        
        if (!move_uploaded_file($_FILES['report_file']['tmp_name'], $upload_path)) {
            $error = "Failed to upload report file!";
        }
    }
    
    if (!isset($error)) {
        // Insert test result
        $insert_query = "INSERT INTO test_results (test_request_id, result, tested_date, lab_technician, notes, report_file) 
                         VALUES (:test_request_id, :result, :tested_date, :lab_technician, :notes, :report_file)";
        
        $insert_stmt = $db->prepare($insert_query);
        $insert_stmt->bindParam(':test_request_id', $request_id);
        $insert_stmt->bindParam(':result', $result);
        $insert_stmt->bindParam(':tested_date', $tested_date);
        $insert_stmt->bindParam(':lab_technician', $lab_technician);
        $insert_stmt->bindParam(':notes', $notes);
        $insert_stmt->bindParam(':report_file', $report_file);
        
        if ($insert_stmt->execute()) {
            // Update test request status to completed
            $update_query = "UPDATE test_requests SET status = 'Completed' WHERE id = :id";
            $update_stmt = $db->prepare($update_query);
            $update_stmt->bindParam(':id', $request_id);
            $update_stmt->execute();
            
            $success = "Test result added successfully!";
        } else {
            $error = "Failed to add test result!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Test Result - COVID-19 Test Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-virus"></i>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="test-requests.php">Test Requests</a></li>
                <li><a href="hospitals.php">Hospitals</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1><i class="fas fa-clipboard-check"></i> Add Test Result</h1>
            <p>Add result for Test ID: <?php echo htmlspecialchars($request['test_id']); ?></p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <div style="margin-top: 1rem;">
                    <a href="manage-request.php?id=<?php echo $request_id; ?>" class="btn" style="text-decoration: none;">View Request</a>
                    <a href="test-requests.php" class="btn btn-secondary" style="text-decoration: none;">Back to Requests</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Test Information -->
        <div class="table-container" style="margin-bottom: 2rem;">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <i class="fas fa-info-circle"></i> Test Information
            </h3>
            <div style="padding: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div>
                    <strong>Test ID:</strong> <?php echo htmlspecialchars($request['test_id']); ?>
                </div>
                <div>
                    <strong>Patient:</strong> <?php echo htmlspecialchars($request['full_name']); ?>
                </div>
                <div>
                    <strong>Test Type:</strong> <?php echo htmlspecialchars($request['test_type']); ?>
                </div>
                <div>
                    <strong>Status:</strong> 
                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                        <?php echo $request['status']; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Add Result Form -->
        <div class="form-container">
            <h3 style="text-align: center; margin-bottom: 2rem; color: #2c5aa0;">
                <i class="fas fa-plus-circle"></i> Add Test Result
            </h3>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="result">Test Result:</label>
                    <select name="result" id="result" required>
                        <option value="">Select Result</option>
                        <option value="Positive">Positive</option>
                        <option value="Negative">Negative</option>
                        <option value="Inconclusive">Inconclusive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tested_date">Tested Date:</label>
                    <input type="date" name="tested_date" id="tested_date" max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="lab_technician">Lab Technician:</label>
                    <input type="text" name="lab_technician" id="lab_technician" placeholder="Enter technician name" required>
                </div>
                
                <div class="form-group">
                    <label for="report_file">Report File (PDF/Image):</label>
                    <input type="file" name="report_file" id="report_file" accept=".pdf,.jpg,.jpeg,.png">
                    <small style="color: #6b7280;">Optional: Upload test report document</small>
                </div>
                
                <div class="form-group">
                    <label for="notes">Additional Notes:</label>
                    <textarea name="notes" id="notes" rows="4" placeholder="Any additional observations or notes..."></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn" style="flex: 1;">
                        <i class="fas fa-save"></i> Save Result
                    </button>
                    <a href="manage-request.php?id=<?php echo $request_id; ?>" class="btn btn-secondary" style="flex: 1; text-decoration: none; text-align: center;">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>

        <div style="margin-top: 2rem; padding: 1rem; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #2c5aa0;">
            <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">
                <i class="fas fa-info-circle"></i> Important Notes:
            </h4>
            <ul style="margin: 0; padding-left: 1.5rem; color: #374151;">
                <li>Ensure all information is accurate before submitting</li>
                <li>The test status will automatically be updated to "Completed"</li>
                <li>Patient will be able to view the result immediately</li>
                <li>Report files should be in PDF, JPG, or PNG format</li>
            </ul>
        </div>
    </div>

    <script>
        // Set default tested date to today
        document.getElementById('tested_date').value = new Date().toISOString().split('T')[0];

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const result = document.getElementById('result').value;
            const testedDate = document.getElementById('tested_date').value;
            const labTechnician = document.getElementById('lab_technician').value;
            
            if (!result || !testedDate || !labTechnician.trim()) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return;
            }
            
            if (confirm('Are you sure you want to add this test result? This action cannot be undone.')) {
                return true;
            } else {
                e.preventDefault();
            }
        });

        // File upload validation
        document.getElementById('report_file').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a PDF, JPG, or PNG file.');
                    this.value = '';
                    return;
                }
                
                if (file.size > maxSize) {
                    alert('File size should be less than 5MB.');
                    this.value = '';
                    return;
                }
            }
        });
    </script>
</body>
</html>