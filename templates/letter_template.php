<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 30px;
        }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
        }
        .letterhead {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #1e3a8a;
        }
        .logo {
            font-size: 32pt;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 10px;
        }
        .institution {
            font-size: 18pt;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 5px;
        }
        .address {
            font-size: 10pt;
            color: #666;
        }
        .reference {
            margin: 30px 0;
            font-weight: bold;
        }
        .date {
            text-align: right;
            margin-bottom: 30px;
            font-size: 11pt;
        }
        .content {
            text-align: justify;
            margin: 20px 0;
        }
        .signature-section {
            margin-top: 60px;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 250px;
            margin-top: 50px;
        }
        .name-title {
            font-weight: bold;
            margin-top: 5px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9pt;
            color: #666;
            padding: 10px;
            border-top: 1px solid #ccc;
        }
        h2 {
            text-align: center;
            color: #1e3a8a;
            text-decoration: underline;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="letterhead">
        <div class="logo">🎓</div>
        <div class="institution">VALLEY VIEW UNIVERSITY</div>
        <div class="address">
            P.O. Box 123, Accra, Ghana | Tel: +233 123 456 789<br>
            Email: admissions@vvu.edu.gh | Website: www.vvu.edu.gh
        </div>
    </div>

    <div class="date">
        Date: <?php echo date('F d, Y'); ?>
    </div>

    <div class="reference">
        Ref: VVU/ADM/<?php echo date('Y'); ?>/<?php echo str_pad($student['id'], 4, '0', STR_PAD_LEFT); ?>
    </div>

    <p>
        <strong><?php echo htmlspecialchars($student['fullname']); ?></strong><br>
        <?php echo htmlspecialchars($student['email']); ?>
    </p>

    <h2>ADMISSION LETTER</h2>

    <p>Dear <?php echo htmlspecialchars($student['fullname']); ?>,</p>

    <div class="content">
        <p>
            On behalf of the <strong>Valley View University</strong>, it is with great pleasure that I inform you 
            that you have been offered <strong>provisional admission</strong> to pursue a course leading to the 
            award of a degree in <strong><?php echo htmlspecialchars($student['program']); ?></strong> for the 
            <strong><?php echo $student['admission_year']; ?>/<?php echo ($student['admission_year'] + 1); ?> academic year</strong>.
        </p>

        <p>
            Your admission is to <strong><?php echo $student['level']; ?></strong> and is subject to the 
            following conditions:
        </p>

        <ol>
            <li>Acceptance of this offer within two (2) weeks of the date of this letter.</li>
            <li>Payment of the prescribed fees as indicated in the fee schedule.</li>
            <li>Submission of all required original certificates and documents for verification.</li>
            <li>Compliance with all University rules and regulations.</li>
            <li>Medical fitness as certified by a recognized medical practitioner.</li>
        </ol>

        <p>
            Please note that failure to comply with any of the above conditions may result in the 
            withdrawal of this offer.
        </p>

        <p>
            You are required to report to the University on <strong>Monday, 
            <?php echo date('F d, Y', strtotime('+30 days')); ?></strong> for registration and orientation.
        </p>

        <p>
            We are confident that you will find your academic pursuit at Valley View University both 
            challenging and rewarding. The University is committed to providing you with quality education 
            and excellent facilities to ensure your success.
        </p>

        <p>
            Once again, congratulations on your admission. We look forward to welcoming you to our 
            prestigious institution.
        </p>
    </div>

    <div class="signature-section">
        <p>Yours faithfully,</p>
        <div class="signature-line"></div>
        <div class="name-title">
            Dr. Emmanuel Mensah<br>
            Director of Admissions<br>
            Valley View University
        </div>
    </div>

    <div class="footer">
        This is an official admission letter from Valley View University<br>
        Generated on <?php echo date('F d, Y \a\t h:i A'); ?>
    </div>
</body>
</html>
