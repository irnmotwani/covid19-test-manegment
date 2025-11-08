<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $test_id = $_POST['test_id'];
    
    // Search for test request
    $query = "SELECT tr.*, u.full_name, u.email, h.name as hospital_name, 
                     trs.result, trs.tested_date, trs.report_file
              FROM test_requests tr 
              JOIN users u ON tr.user_id = u.id 
              LEFT JOIN hospitals h ON tr.hospital_id = h.id 
              LEFT JOIN test_results trs ON tr.id = trs.test_request_id 
              WHERE tr.test_id = :test_id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':test_id', $test_id);
    $stmt->execute();
    
    $test = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Search Results - COVID-19 Test Management</title>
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
                <li><a href="../index.php">Home</a></li>
                <li><a href="../auth/login.php">Login</a></li>
                <li><a href="../auth/register.php">Register</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Test Search Results</h1>
            <p>Search results for Test ID: <?php echo htmlspecialchars($test_id ?? ''); ?></p>
        </div>

        <?php if (isset($test) && $test): ?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <!-- Test Information -->
                <div class="table-container">
                    <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Test Information</h3>
                    <div style="padding: 1.5rem;">
                        <p><strong>Test ID:</strong> <?php echo htmlspecialchars($test['test_id']); ?></p>
                        <p><strong>Patient Name:</strong> <?php echo htmlspecialchars($test['full_name']); ?></p>
                        <p><strong>Test Type:</strong> <?php echo htmlspecialchars($test['test_type']); ?></p>
                        <p><strong>Request Date:</strong> <?php echo date('M d, Y', strtotime($test['created_at'])); ?></p>
                        <p><strong>Status:</strong> 
                            <span class="status-badge status-<?php echo strtolower($test['status']); ?>">
                                <?php echo $test['status']; ?>
                            </span>
                        </p>
                        <?php if ($test['hospital_name']): ?>
                            <p><strong>Hospital:</strong> <?php echo htmlspecialchars($test['hospital_name']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Test Result -->
                <div class="table-container">
                    <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Test Result</h3>
                    <div style="padding: 1.5rem;">
                        <?php if ($test['result']): ?>
                            <p><strong>Result:</strong> 
                                <span class="status-badge <?php echo $test['result'] == 'Positive' ? 'status-cancelled' : 'status-approved'; ?>">
                                    <?php echo htmlspecialchars($test['result']); ?>
                                </span>
                            </p>
                            <p><strong>Tested Date:</strong> <?php echo date('M d, Y', strtotime($test['tested_date'])); ?></p>
                            <?php if ($test['report_file']): ?>
                                <p><strong>Report:</strong> <a href="../uploads/reports/<?php echo htmlspecialchars($test['report_file']); ?>" target="_blank" style="color: #2c5aa0;">Download Report</a></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p style="color: #6b7280; font-style: italic;">Test result not available yet. Please check back later.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($test['symptoms']): ?>
                <div class="table-container" style="margin-top: 2rem;">
                    <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Reported Symptoms</h3>
                    <div style="padding: 1.5rem;">
                        <p><?php echo htmlspecialchars($test['symptoms']); ?></p>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="table-container">
                <div style="padding: 2rem; text-align: center;">
                    <i class="fas fa-search" style="font-size: 3rem; color: #6b7280; margin-bottom: 1rem;"></i>
                    <h3 style="color: #6b7280; margin-bottom: 1rem;">Test Not Found</h3>
                    <p style="color: #6b7280;">No test found with ID: <strong><?php echo htmlspecialchars($test_id ?? ''); ?></strong></p>
                    <p style="color: #6b7280;">Please check the Test ID and try again.</p>
                    <a href="../index.php" class="btn" style="margin-top: 1rem; display: inline-block;">Back to Home</a>
                </div>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="../index.php" class="btn btn-secondary">Search Another Test</a>
        </div>
    </div>
</body>
</html>