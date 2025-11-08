<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'user') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $test_type = $_POST['test_type'];
    $symptoms = $_POST['symptoms'];
    $preferred_date = $_POST['preferred_date'];
    $preferred_time = $_POST['preferred_time'];
    
    // Generate unique test ID
    $test_id = 'COVID' . date('Ymd') . rand(1000, 9999);
    
    $query = "INSERT INTO test_requests (user_id, test_id, test_type, symptoms, preferred_date, preferred_time) 
              VALUES (:user_id, :test_id, :test_type, :symptoms, :preferred_date, :preferred_time)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->bindParam(':test_id', $test_id);
    $stmt->bindParam(':test_type', $test_type);
    $stmt->bindParam(':symptoms', $symptoms);
    $stmt->bindParam(':preferred_date', $preferred_date);
    $stmt->bindParam(':preferred_time', $preferred_time);
    
    if ($stmt->execute()) {
        $success = "Test request submitted successfully! Your Test ID is: " . $test_id;
    } else {
        $error = "Failed to submit test request!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Test - COVID-19 Test Management</title>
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

    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 2rem; color: #2c5aa0;">Book COVID-19 Test</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="test_type">Test Type:</label>
                <select name="test_type" id="test_type" required>
                    <option value="">Select Test Type</option>
                    <option value="RT-PCR">RT-PCR Test</option>
                    <option value="Rapid Antigen">Rapid Antigen Test</option>
                    <option value="Antibody">Antibody Test</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="symptoms">Symptoms (if any):</label>
                <textarea name="symptoms" id="symptoms" rows="4" placeholder="Describe any symptoms you're experiencing..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="preferred_date">Preferred Date:</label>
                <input type="date" name="preferred_date" id="preferred_date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="preferred_time">Preferred Time:</label>
                <input type="time" name="preferred_time" id="preferred_time" required>
            </div>
            
            <button type="submit" class="btn">Submit Test Request</button>
        </form>
        
        <div style="margin-top: 2rem; padding: 1rem; background: #f0f9ff; border-radius: 8px; border-left: 4px solid #2c5aa0;">
            <h4 style="color: #2c5aa0; margin-bottom: 0.5rem;">Important Information:</h4>
            <ul style="margin: 0; padding-left: 1.5rem; color: #374151;">
                <li>Test requests are subject to approval by our medical team</li>
                <li>You will be notified once a hospital is assigned</li>
                <li>Please arrive 15 minutes before your scheduled time</li>
                <li>Bring a valid ID and your test ID for verification</li>
            </ul>
        </div>
    </div>
</body>
</html>