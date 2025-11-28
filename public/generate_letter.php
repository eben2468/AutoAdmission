<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_auth();

// Check if student ID is provided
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

// Set headers for PDF download
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="Admission_Letter_' . str_replace(' ', '_', $student['fullname']) . '.pdf"');

// Try to load Dompdf with better error handling
try {
    // Check if Dompdf is available
    $autoload_file = __DIR__ . '/../pdf/dompdf/autoload.inc.php';
    
    if (!file_exists($autoload_file)) {
        throw new Exception("Dompdf not found. Please download it from https://github.com/dompdf/dompdf/releases");
    }
    
    require_once $autoload_file;
} catch (Exception $e) {
    // Handle autoload error early
    die("Error loading PDF library: " . $e->getMessage());
}

use Dompdf\Dompdf;
use Dompdf\Options;

try {
    // Configure Dompdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true); // Re-enable HTML5 parser now that we have dependencies
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'Helvetica');
    
    $dompdf = new Dompdf($options);
    
    // Generate simpler HTML content (HTML4 compatible)
    ob_start();
    ?>
    <!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            margin: 30px;
        }
        .letterhead {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #003366;
        }
        .logo {
            font-size: 28pt;
            font-weight: bold;
            color: #003366;
            margin-bottom: 10px;
        }
        .institution {
            font-size: 16pt;
            font-weight: bold;
            color: #003366;
            margin-bottom: 5px;
        }
        .address {
            font-size: 9pt;
            color: #666;
        }
        .date {
            text-align: right;
            margin-bottom: 20px;
        }
        h2 {
            text-align: center;
            color: #003366;
            text-decoration: underline;
            margin: 20px 0;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    <div class="letterhead">
        <div class="logo">
            <img src="http://localhost/AutoAdmission/assets/images/logo.jpg" alt="VVU Logo" style="height: 100px;">
        </div>
        <div class="institution">VALLEY VIEW UNIVERSITY</div>
        <div class="address">
            P.O. Box 123, Accra, Ghana<br/>
            Tel: +233 123 456 789 | Email: admissions@vvu.edu.gh
        </div>
    </div>

    <div class="date">
        <strong>Date:</strong> <?php echo date('F d, Y'); ?>
    </div>

    <p>
        <strong>Ref:</strong> VVU/ADM/<?php echo date('Y'); ?>/<?php echo str_pad($student['id'], 4, '0', STR_PAD_LEFT); ?>
    </p>

    <p>
        <strong><?php echo htmlspecialchars($student['fullname']); ?></strong><br/>
        <?php echo htmlspecialchars($student['email']); ?>
    </p>

    <h2>ADMISSION LETTER</h2>

    <p>Dear <?php echo htmlspecialchars($student['fullname']); ?>,</p>

    <p>
        On behalf of <strong>Valley View University</strong>, it is with great pleasure that I inform you 
        that you have been offered <strong>provisional admission</strong> to pursue a degree in 
        <strong><?php echo htmlspecialchars($student['program']); ?></strong> for the 
        <strong><?php echo $student['admission_year']; ?>/<?php echo ($student['admission_year'] + 1); ?> academic year</strong>.
    </p>

    <p>
        Your admission is to <strong><?php echo $student['level']; ?></strong> and is subject to the 
        following conditions:
    </p>

    <ol>
        <li>Acceptance of this offer within two (2) weeks of the date of this letter.</li>
        <li>Payment of the prescribed fees as indicated in the fee schedule.</li>
        <li>Submission of all required original certificates for verification.</li>
        <li>Compliance with all University rules and regulations.</li>
        <li>Medical fitness as certified by a recognized medical practitioner.</li>
    </ol>

    <p>
        You are required to report to the University on <strong>
        <?php echo date('F d, Y', strtotime('+30 days')); ?></strong> for registration and orientation.
    </p>

    <p>
        Once again, congratulations on your admission. We look forward to welcoming you to our 
        prestigious institution.
    </p>

    <div class="signature-section">
        <p>Yours faithfully,</p>
        <div class="signature-line"></div>
        <p>
            <strong>Mr. Ebenezer Owusu</strong><br/>
            Director of Admissions<br/>
            Valley View University
        </p>
    </div>
</body>
</html>
    <?php
    $html = ob_get_clean();
    
    // Load HTML to Dompdf
    $dompdf->loadHtml($html);
    
    // Set paper size
    $dompdf->setPaper('A4', 'portrait');
    
    // Render PDF
    $dompdf->render();
    
    // Output PDF
    echo $dompdf->output();
    
} catch (Exception $e) {
    // If Dompdf fails, show a helpful error page
    header('Content-Type: text/html');
    echo "<!DOCTYPE html><html><head><title>PDF Generation Error</title></head><body>";
    echo "<h1>PDF Generation Error</h1>";
    echo"<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Solution:</strong></p>";
    echo "<ul>";
    echo "<li>Download Dompdf from <a href='https://github.com/dompdf/dompdf/releases/download/v3.0.0/dompdf-v3.0.0.zip'>here</a></li>";
    echo "<li>Extract it to: <code>c:\\xampp\\htdocs\\AutoAdmission\\pdf\\dompdf\\</code></li>";
    echo "<li>Or use an older standalone version without dependencies</li>";
    echo "</ul>";
    echo "<p><a href='students.php'>← Back to Students</a></p>";
    echo "</body></html>";
}
?>
