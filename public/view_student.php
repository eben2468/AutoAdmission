<?php
$page_title = 'View Student';
require_once '../includes/header.php';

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
?>

<div class="form-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #1e3a8a; font-size: 22px;">
            <i class="fas fa-user"></i> Student Details
        </h2>
        <div>
            <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="generate_letter.php?id=<?php echo $student['id']; ?>" class="btn btn-success btn-sm">
                <i class="fas fa-file-pdf"></i> Generate PDF
            </a>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151; width: 30%;">Student ID</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo $student['id']; ?></td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151;">Full Name</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo htmlspecialchars($student['fullname']); ?></td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151;">Email Address</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo htmlspecialchars($student['email']); ?></td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151;">Program</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo htmlspecialchars($student['program']); ?></td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151;">Admission Year</td>
            <td style="padding: 15px; color: #4b5563;">
                <span class="badge badge-primary"><?php echo $student['admission_year']; ?></span>
            </td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 15px; font-weight: 600; color: #374151;">Level</td>
            <td style="padding: 15px; color: #4b5563;">
                <span class="badge badge-success"><?php echo $student['level']; ?></span>
            </td>
        </tr>
        <tr>
            <td style="padding: 15px; font-weight: 600; color: #374151;">Date Added</td>
            <td style="padding: 15px; color: #4b5563;"><?php echo date('F d, Y - h:i A', strtotime($student['date_created'])); ?></td>
        </tr>
    </table>

    <div class="form-actions" style="margin-top: 30px;">
        <a href="students.php" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Back to Students
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
