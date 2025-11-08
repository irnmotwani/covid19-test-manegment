<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$test_id = $_GET['id'] ?? 0;

// Get test details
$query = "SELECT tr.*, h.name as hospital_name, h.address as hospital_address, h.phone as hospital_phone,
                 trs.result, trs.tested_date, trs.lab_technician, trs.notes, trs.report_file
          FROM test_requests tr 
          LEFT JOIN hospitals h ON tr.hospital_id = h.id 
          LEFT JOIN test_results trs ON tr.id = trs.test_request_id 
          WHERE tr.id = :id AND tr.user_id = :user_id";

$stmt = $db->prepare($query);
$stmt->bindParam(':id', $test_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$test = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$test) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Details - COVID-19 Test Management</title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard">
        <div class="dashboard-header">
            <h1>Test Details - <?php echo htmlspecialchars($test['test_id']); ?></h1>
            <p>Complete information about your COVID-19 test</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Test Information -->
            <div class="table-container">
                <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <i class="fas fa-vial"></i> Test Information
                </h3>
                <div style="padding: 1.5rem;">
                    <div style="margin-bottom: 1rem;">
                        <strong>Test ID:</strong> 
                        <span style="color: #2c5aa0; font-weight: bold;"><?php echo htmlspecialchars($test['test_id']); ?></span>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Test Type:</strong> <?php echo htmlspecialchars($test['test_type']); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Status:</strong> 
                        <span class="status-badge status-<?php echo strtolower($test['status']); ?>">
                            <?php echo $test['status']; ?>
                        </span>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Preferred Date:</strong> <?php echo date('M d, Y', strtotime($test['preferred_date'])); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Preferred Time:</strong> <?php echo date('h:i A', strtotime($test['preferred_time'])); ?>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <strong>Request Date:</strong> <?php echo date('M d, Y h:i A', strtotime($test['created_at'])); ?>
                    </div>
                </div>
            </div>

            <!-- Hospital Information -->
            <div class="table-container">
                <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                    <i class="fas fa-hospital"></i> Hospital Information
                </h3>
                <div style="padding: 1.5rem;">
                    <?php if ($test['hospital_name']): ?>
                        <div style="margin-bottom: 1rem;">
                            <strong>Hospital:</strong> <?php echo htmlspecialchars($test['hospital_name']); ?>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <strong>Address:</strong> <?php echo htmlspecialchars($test['hospital_address']); ?>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <strong>Phone:</strong> <?php echo htmlspecialchars($test['hospital_phone']); ?>
                        </div>
                        <div style="padding: 1rem; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #2c5aa0;">
                            <p style="margin: 0; color: #2c5aa0; font-weight: 500;">
                                <i class="fas fa-info-circle"></i> Please arrive 15 minutes before your scheduled time
                            </p>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; color: #6b7280; padding: 2rem;">
                            <i class="fas fa-clock" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                            <p>Hospital assignment pending</p>
                            <p style="font-size: 0.9rem;">You will be notified once a hospital is assigned</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ($test['symptoms']): ?>
        <!-- Symptoms -->
        <div class="table-container" style="margin-bottom: 2rem;">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <i class="fas fa-thermometer-half"></i> Reported Symptoms
            </h3>
            <div style="padding: 1.5rem;">
                <p><?php echo nl2br(htmlspecialchars($test['symptoms'])); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Test Result -->
        <div class="table-container">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <i class="fas fa-clipboard-check"></i> Test Result
            </h3>
            <div style="padding: 1.5rem;">
                <?php if ($test['result']): ?>
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div style="display: inline-block; padding: 2rem; border-radius: 15px; <?php echo $test['result'] == 'Positive' ? 'background: #fee2e2; border: 2px solid #ef4444;' : 'background: #d1fae5; border: 2px solid #10b981;'; ?>">
                            <i class="fas <?php echo $test['result'] == 'Positive' ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?>" style="font-size: 3rem; color: <?php echo $test['result'] == 'Positive' ? '#ef4444' : '#10b981'; ?>; margin-bottom: 1rem;"></i>
                            <h2 style="margin: 0; color: <?php echo $test['result'] == 'Positive' ? '#ef4444' : '#10b981'; ?>;">
                                <?php echo htmlspecialchars($test['result']); ?>
                            </h2>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div>
                            <strong>Tested Date:</strong> <?php echo date('M d, Y', strtotime($test['tested_date'])); ?>
                        </div>
                        <div>
                            <strong>Lab Technician:</strong> <?php echo htmlspecialchars($test['lab_technician']); ?>
                        </div>
                    </div>
                    
                    <?php if ($test['notes']): ?>
                        <div style="margin-top: 1rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                            <strong>Notes:</strong><br>
                            <?php echo nl2br(htmlspecialchars($test['notes'])); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($test['report_file']): ?>
                        <div style="margin-top: 1rem; text-align: center;">
                            <a href="../uploads/reports/<?php echo htmlspecialchars($test['report_file']); ?>" 
                               target="_blank" class="btn" style="text-decoration: none;">
                                <i class="fas fa-download"></i> Download Report
                            </a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div style="text-align: center; color: #6b7280; padding: 3rem;">
                        <i class="fas fa-hourglass-half" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                        <h3>Result Pending</h3>
                        <p>Your test result is not available yet. Please check back later.</p>
                        <p style="font-size: 0.9rem;">You will be notified once the result is ready.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="dashboard.php" class="btn btn-secondary" style="text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>