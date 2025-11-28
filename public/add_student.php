<?php
$page_title = 'Add New Student';
require_once '../includes/header.php';

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $program = mysqli_real_escape_string($conn, $_POST['program']);
    $admission_year = mysqli_real_escape_string($conn, $_POST['admission_year']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address!';
    } else {
        $query = "INSERT INTO students (fullname, email, program, admission_year, level) 
                  VALUES ('$fullname', '$email', '$program', '$admission_year', '$level')";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Student added successfully!';
            // Clear form
            $_POST = array();
        } else {
            $error = 'Failed to add student. Please try again.';
        }
    }
}
?>

<?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo $success; ?>
        <a href="students.php" style="margin-left: 15px;">View all students</a>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h2 style="margin-bottom: 25px; color: #1e3a8a; font-size: 22px;">
        <i class="fas fa-user-plus"></i> Add New Student
    </h2>

    <form method="POST" action="" id="studentForm">
        <div class="form-group">
            <label for="fullname">Full Name *</label>
            <input type="text" id="fullname" name="fullname" required 
                   placeholder="Enter student's full name"
                   value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" required 
                   placeholder="student@example.com"
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="program">Program *</label>
            <select id="program" name="program" required>
                <option value="">Select a program</option>
                <option value="Computer Science" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Computer Science') ? 'selected' : ''; ?>>Computer Science</option>
                <option value="Business Administration" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Business Administration') ? 'selected' : ''; ?>>Business Administration</option>
                <option value="Engineering" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                <option value="Medicine" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Medicine') ? 'selected' : ''; ?>>Medicine</option>
                <option value="Law" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Law') ? 'selected' : ''; ?>>Law</option>
                <option value="Education" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Education') ? 'selected' : ''; ?>>Education</option>
                <option value="Accounting" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Accounting') ? 'selected' : ''; ?>>Accounting</option>
                <option value="Nursing" <?php echo (isset($_POST['program']) && $_POST['program'] == 'Nursing') ? 'selected' : ''; ?>>Nursing</option>
            </select>
        </div>

        <div class="form-group">
            <label for="admission_year">Admission Year *</label>
            <select id="admission_year" name="admission_year" required>
                <option value="">Select year</option>
                <?php 
                $current_year = date('Y');
                for ($year = $current_year; $year >= $current_year - 10; $year--): 
                ?>
                    <option value="<?php echo $year; ?>" <?php echo (isset($_POST['admission_year']) && $_POST['admission_year'] == $year) ? 'selected' : ''; ?>>
                        <?php echo $year; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="level">Level *</label>
            <select id="level" name="level" required>
                <option value="">Select level</option>
                <option value="Level 100" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Level 100') ? 'selected' : ''; ?>>Level 100</option>
                <option value="Level 200" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Level 200') ? 'selected' : ''; ?>>Level 200</option>
                <option value="Level 300" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Level 300') ? 'selected' : ''; ?>>Level 300</option>
                <option value="Level 400" <?php echo (isset($_POST['level']) && $_POST['level'] == 'Level 400') ? 'selected' : ''; ?>>Level 400</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Add Student
            </button>
            <a href="students.php" class="btn btn-danger">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
