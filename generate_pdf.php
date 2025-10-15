<?php
// Sanjay Computer Academy - PDF Generation
require_once 'vendor/autoload.php'; // DOMPDF
require_once 'config.php';

// Use DOMPDF
use Dompdf\Dompdf;
use Dompdf\Options;

// Function to generate test result PDF
function generateTestResultPDF($testId) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT t.*, s.name as student_name, s.email, s.phone, c.course_name FROM tests t JOIN students s ON t.student_id = s.id LEFT JOIN courses c ON s.course_id = c.id WHERE t.id = ?");
        $stmt->execute([$testId]);
        $test = $stmt->fetch();

        if (!$test) {
            return false;
        }

        // Calculate percentage and grade
        $percentage = ($test['marks_obtained'] / $test['total_marks']) * 100;
        $grade = getGrade($percentage);

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Test Result - Sanjay Computer Academy</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
                .logo { font-size: 24px; font-weight: bold; color: #4f46e5; }
                .institute-info { margin: 10px 0; }
                .result-card { border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; }
                .student-info { margin-bottom: 20px; }
                .test-details { margin-bottom: 20px; }
                .marks-section { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
                .footer { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; }
                .signature { margin-top: 60px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background-color: #f2f2f2; }
                .grade-excellent { color: #059669; font-weight: bold; }
                .grade-good { color: #0ea5e9; font-weight: bold; }
                .grade-average { color: #f59e0b; font-weight: bold; }
                .grade-poor { color: #dc2626; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="logo">SANJAY COMPUTER ACADEMY</div>
                <div class="institute-info">Near Govt Hospital, Main Road, Korar, Kanker, Chhattisgarh</div>
                <div class="institute-info">Phone: +91-XXXX-XXXXXX | Email: info@sca.com</div>
            </div>

            <h2 style="text-align: center; color: #4f46e5;">TEST RESULT</h2>

            <div class="result-card">
                <div class="student-info">
                    <h3>Student Information</h3>
                    <table>
                        <tr><th>Student Name:</th><td>' . htmlspecialchars($test['student_name']) . '</td></tr>
                        <tr><th>Email:</th><td>' . htmlspecialchars($test['email']) . '</td></tr>
                        <tr><th>Phone:</th><td>' . htmlspecialchars($test['phone']) . '</td></tr>
                        <tr><th>Course:</th><td>' . htmlspecialchars($test['course_name']) . '</td></tr>
                    </table>
                </div>

                <div class="test-details">
                    <h3>Test Details</h3>
                    <table>
                        <tr><th>Subject:</th><td>' . htmlspecialchars($test['subject']) . '</td></tr>
                        <tr><th>Test Month:</th><td>' . htmlspecialchars($test['month']) . '</td></tr>
                        <tr><th>Test Date:</th><td>' . formatDate($test['test_date']) . '</td></tr>
                    </table>
                </div>

                <div class="marks-section">
                    <h3>Marks Obtained</h3>
                    <table>
                        <tr>
                            <th>Marks Obtained</th>
                            <th>Total Marks</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                        </tr>
                        <tr>
                            <td>' . $test['marks_obtained'] . '</td>
                            <td>' . $test['total_marks'] . '</td>
                            <td>' . number_format($percentage, 2) . '%</td>
                            <td class="grade-' . strtolower($grade['class']) . '">' . $grade['name'] . '</td>
                        </tr>
                    </table>
                </div>';

        if ($test['remarks']) {
            $html .= '
                <div class="remarks">
                    <h3>Remarks</h3>
                    <p>' . htmlspecialchars($test['remarks']) . '</p>
                </div>';
        }

        $html .= '
            </div>

            <div class="footer">
                <div class="signature">
                    <p>Teacher Signature: ________________________</p>
                    <p>Date: ' . date('d/m/Y') . '</p>
                </div>
                <p><strong>Generated on:</strong> ' . date('d M Y, h:i A') . '</p>
                <p>© 2025 Sanjay Computer Academy. All rights reserved.</p>
            </div>
        </body>
        </html>';

        return $html;

    } catch(PDOException $e) {
        return false;
    }
}

// Function to generate fee receipt PDF
function generateFeeReceiptPDF($receiptNo) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT ft.*, s.name as student_name, s.email, s.phone, s.address, c.course_name FROM fee_transactions ft JOIN students s ON ft.student_id = s.id LEFT JOIN courses c ON s.course_id = c.id WHERE ft.receipt_no = ?");
        $stmt->execute([$receiptNo]);
        $fee = $stmt->fetch();

        if (!$fee) {
            return false;
        }

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Fee Receipt - Sanjay Computer Academy</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
                .logo { font-size: 24px; font-weight: bold; color: #059669; }
                .institute-info { margin: 5px 0; }
                .receipt-card { border: 2px solid #059669; padding: 30px; margin: 20px 0; border-radius: 8px; }
                .receipt-header { background: #059669; color: white; padding: 15px; text-align: center; margin: -30px -30px 20px -30px; border-radius: 8px 8px 0 0; }
                .student-info { margin-bottom: 20px; }
                .payment-details { margin-bottom: 20px; }
                .amount-section { background: #f0fdf4; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
                .amount { font-size: 24px; font-weight: bold; color: #059669; }
                .footer { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; }
                .signature { margin-top: 60px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background-color: #f2f2f2; width: 40%; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="logo">SANJAY COMPUTER ACADEMY</div>
                <div class="institute-info">Near Govt Hospital, Main Road, Korar, Kanker, Chhattisgarh</div>
                <div class="institute-info">Phone: +91-XXXX-XXXXXX | Email: info@sca.com</div>
            </div>

            <div class="receipt-card">
                <div class="receipt-header">
                    <h3>FEE RECEIPT</h3>
                </div>

                <div style="text-align: center; margin-bottom: 20px;">
                    <strong>Receipt No:</strong> ' . htmlspecialchars($fee['receipt_no']) . '
                </div>

                <div class="student-info">
                    <h4>Student Information</h4>
                    <table>
                        <tr><th>Student Name:</th><td>' . htmlspecialchars($fee['student_name']) . '</td></tr>
                        <tr><th>Email:</th><td>' . htmlspecialchars($fee['email']) . '</td></tr>
                        <tr><th>Phone:</th><td>' . htmlspecialchars($fee['phone']) . '</td></tr>
                        <tr><th>Course:</th><td>' . htmlspecialchars($fee['course_name']) . '</td></tr>
                        <tr><th>Address:</th><td>' . htmlspecialchars($fee['address']) . '</td></tr>
                    </table>
                </div>

                <div class="payment-details">
                    <h4>Payment Details</h4>
                    <table>
                        <tr><th>Amount Paid:</th><td>' . formatCurrency($fee['amount']) . '</td></tr>
                        <tr><th>Payment Date:</th><td>' . formatDate($fee['date']) . '</td></tr>
                        <tr><th>Payment Mode:</th><td>' . htmlspecialchars($fee['mode']) . '</td></tr>';

        if ($fee['remarks']) {
            $html .= '<tr><th>Remarks:</th><td>' . htmlspecialchars($fee['remarks']) . '</td></tr>';
        }

        $html .= '
                    </table>
                </div>

                <div class="amount-section">
                    <div class="amount">₹' . number_format($fee['amount'], 2) . '</div>
                    <p><strong>Amount Received</strong></p>
                </div>
            </div>

            <div class="footer">
                <div class="signature">
                    <p>Authorized Signature: ________________________</p>
                    <p>Date: ' . date('d/m/Y') . '</p>
                </div>
                <p><strong>Generated on:</strong> ' . date('d M Y, h:i A') . '</p>
                <p>© 2025 Sanjay Computer Academy. All rights reserved.</p>
                <p><em>This is a computer generated receipt.</em></p>
            </div>
        </body>
        </html>';

        return $html;

    } catch(PDOException $e) {
        return false;
    }
}

// Function to get grade based on percentage
function getGrade($percentage) {
    if ($percentage >= 90) {
        return ['name' => 'Excellent', 'class' => 'excellent'];
    } elseif ($percentage >= 75) {
        return ['name' => 'Very Good', 'class' => 'good'];
    } elseif ($percentage >= 60) {
        return ['name' => 'Good', 'class' => 'good'];
    } elseif ($percentage >= 40) {
        return ['name' => 'Average', 'class' => 'average'];
    } else {
        return ['name' => 'Needs Improvement', 'class' => 'poor'];
    }
}

// Function to generate and output PDF
function generatePDF($html, $filename) {
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->stream($filename, array('Attachment' => 1));
    exit();
}

// Handle PDF generation requests
if (isset($_GET['type'])) {
    $type = $_GET['type'];

    if ($type === 'test_result' && isset($_GET['test_id'])) {
        $testId = $_GET['test_id'];
        $html = generateTestResultPDF($testId);

        if ($html) {
            generatePDF($html, 'test_result_' . $testId . '.pdf');
        } else {
            echo 'Test result not found.';
            exit();
        }
    } elseif ($type === 'fee_receipt' && isset($_GET['receipt_no'])) {
        $receiptNo = $_GET['receipt_no'];
        $html = generateFeeReceiptPDF($receiptNo);

        if ($html) {
            generatePDF($html, 'fee_receipt_' . $receiptNo . '.pdf');
        } else {
            echo 'Fee receipt not found.';
            exit();
        }
    } else {
        echo 'Invalid request.';
        exit();
    }
}
?>
