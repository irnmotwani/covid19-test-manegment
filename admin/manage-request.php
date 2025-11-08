<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$request_id = $_GET['id'] ?? 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $hospital_id = $_POST['hospital_id'] ?? null;
    
    $update_query = "UPDATE test_requests SET status = :status, hospital_id = :hospital_id WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':status', $status);
    $update_stmt->bindParam(':hospital_id', $hospital_id);
    $update_stmt->bindParam(':id', $request_id);
    
    if ($update_stmt->execute()) {
        $success = "Test request updated successfully!";
    } else {
        $error = "Failed to update test request!";
    }
}

// Get test request details
$request_query = "SELECT tr.*, u.full_name, u.email, u.phone, u.address, u.date_of_birth, u.gender,
                         h.name as hospital_name, h.address as hospital_address, h.phone as hospital_phone
                  FROM test_requests tr 
                  JOIN users u ON tr.user_id = u.id 
                  LEFT JOIN hospitals h ON tr.hospital_id = h.id 
                  WHERE tr.id = :id";
$request_stmt = $db->prepare($request_query);
$request_stmt->bindParam(':id', $request_id);
$request_stmt->execute();
$request = $request_stmt->fetch(PDO::FETCH_ASSOC);

if (!$request) {
    header("Location: test-requests.php");
    exit();
}

// Get hospitals
$hospitals_query = "SELECT * FROM hospitals ORDER BY name";
$hospitals_stmt = $db->prepare($hospitals_query);
$hospitals_stmt->execute();
$hospitals = $hospitals_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get test result if exists
$result_query = "SELECT * FROM test_results WHERE test_request_id = :id";
$result_stmt = $db->prepare($result_query);
$result_stmt->bindParam(':id', $request_id);
$result_stmt->execute();
$result = $result_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Request - COVID-19 Test Management</title>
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
            <h1>Manage Test Request - <?php echo htmlspecialchars($request['test_id']); ?></h1>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Patient Information -->
            <div class="table-container">
                <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Patient Information</h3>
                <div style="padding: 1.5rem;">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($request['full_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($request['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($request['phone']); ?></p>
                    <p><strong>Date of Birth:</strong> <?php echo date('M d, Y', strtotime($request['date_of_birth'])); ?></p>
                    <p><strong>Gender:</strong> <?php echo htmlspecialchars($request['gender']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($request['address']); ?></p>
                </div>
            </div>

            <!-- Test Information -->
            <div class="table-container">
                <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Test Information</h3>
                <div style="padding: 1.5rem;">
                    <p><strong>Test ID:</strong> <?php echo htmlspecialchars($request['test_id']); ?></p>
                    <p><strong>Test Type:</strong> <?php echo htmlspecialchars($request['test_type']); ?></p>
                    <p><strong>Preferred Date:</strong> <?php echo date('M d, Y', strtotime($request['preferred_date'])); ?></p>
                    <p><strong>Preferred Time:</strong> <?php echo date('h:i A', strtotime($request['preferred_time'])); ?></p>
                    <p><strong>Symptoms:</strong> <?php echo $request['symptoms'] ? htmlspecialchars($request['symptoms']) : 'None reported'; ?></p>
                    <p><strong>Request Date:</strong> <?php echo date('M d, Y h:i A', strtotime($request['created_at'])); ?></p>
                </div>
            </div>
        </div>

        <!-- Management Form -->
        <div class="form-container" style="margin-top: 2rem;">
            <h3 style="text-align: center; margin-bottom: 2rem; color: #2c5aa0;">Update Request Status</h3>
            
            <form method="POST">
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select name="status" id="status" required>
                        <option value="Pending" <?php echo $request['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo $request['status'] == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="Sample Collected" <?php echo $request['status'] == 'Sample Collected' ? 'selected' : ''; ?>>Sample Collected</option>
                        <option value="Testing" <?php echo $request['status'] == 'Testing' ? 'selected' : ''; ?>>Testing</option>
                        <option value="Completed" <?php echo $request['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="Cancelled" <?php echo $request['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="hospital_id">Assign Hospital:</label>
                    <select name="hospital_id" id="hospital_id">
                        <option value="">Select Hospital</option>
                        <?php foreach ($hospitals as $hospital): ?>
                            <option value="<?php echo $hospital['id']; ?>" <?php echo $request['hospital_id'] == $hospital['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($hospital['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn">Update Request</button>
            </form>
        </div>

        <?php if ($request['hospital_name']): ?>
        <!-- Assigned Hospital -->
        <div class="table-container" style="margin-top: 2rem;">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Assigned Hospital</h3>
            <div style="padding: 1.5rem;">
                <p><strong>Hospital:</strong> <?php echo htmlspecialchars($request['hospital_name']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($request['hospital_address']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($request['hospital_phone']); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($result): ?>
        <!-- Test Result -->
        <div class="table-container" style="margin-top: 2rem;">
            <h3 style="padding: 1rem; margin: 0; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">Test Result</h3>
            <div style="padding: 1.5rem;">
                <p><strong>Result:</strong> 
                    <span class="status-badge <?php echo $result['result'] == 'Positive' ? 'status-cancelled' : 'status-approved'; ?>">
                        <?php echo htmlspecialchars($result['result']); ?>
                    </span>
                </p>
                <p><strong>Tested Date:</strong> <?php echo date('M d, Y', strtotime($result['tested_date'])); ?></p>
                <p><strong>Lab Technician:</strong> <?php echo htmlspecialchars($result['lab_technician']); ?></p>
                <?php if ($result['notes']): ?>
                    <p><strong>Notes:</strong> <?php echo htmlspecialchars($result['notes']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <!-- Add Result Form -->
        <div class="form-container" style="margin-top: 2rem;">
            <h3 style="text-align: center; margin-bottom: 2rem; color: #2c5aa0;">Add Test Result</h3>
            <a href="add-result.php?request_id=<?php echo $request_id; ?>" class="btn">Add Test Result</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>