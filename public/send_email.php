<?php
$page_title = 'Send Email';
require_once '../includes/header.php';

$success = '';
$error = '';

// Get student ID
if (!isset($_GET['id'])) {
    header('Location: students.php');
    exit();
}

$id = intval($_GET['id']);

// Fetch student data
$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: students.php');
    exit();
}

$student = mysqli_fetch_assoc($result);

// Handle email sending (basic PHP mail function)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $to = $student['email'];
    $subject = "Admission Letter - Valley View University";
    $message = "Dear " . $student['fullname'] . ",\n\n";
    $message .= "Congratulations! You have been admitted to " . $student['program'] . ".\n\n";
    $message .= "Please visit the admission portal to download your admission letter.\n\n";
    $message .= "Best regards,\nValley View University";
    
    $headers = "From: admissions@vvu.edu.gh\r\n";
    $headers .= "Reply-To: admissions@vvu.edu.gh\r\n";
    
    if (mail($to, $subject, $message, $headers)) {
        $success = "Email sent successfully to " . $student['email'];
    } else {
        $error = "Failed to send email. Please check your server configuration.";
    }
}
?>

<div class="form-container">
    <h2 style="margin-bottom: 25px; color: #1e3a8a; font-size: 22px;">
        <i class="fas fa-envelope"></i> Send Admission Email
    </h2>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <strong>Note:</strong> Email functionality requires proper server configuration. 
        Make sure your server has mail() function enabled or configure PHPMailer.
    </div>

    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151; width: 30%;">Student Name</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo htmlspecialchars($student['fullname']); ?></td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151;">Email Address</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo htmlspecialchars($student['email']); ?></td>
        </tr>
        <tr>
            <td style="padding: 15px; font-weight: 600; color: #374151;">Program</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo htmlspecialchars($student['program']); ?></td>
        </tr>
    </table>

    <form method="POST" action="">
        <div class="form-actions">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Send Email
            </button>
            <a href="students.php" class="btn btn-danger">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
