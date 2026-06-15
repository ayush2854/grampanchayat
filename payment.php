<?php
session_start();
require('fpdf/fpdf.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit();
}

if (isset($_POST['pay'])) {
    $conn = new mysqli('localhost', 'root', '', 'grampanchayat');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $tax_id = $_POST['tax_id'];
    $sql = "UPDATE taxes SET status='paid' WHERE id='$tax_id'";

    if ($conn->query($sql) === TRUE) {
        // Fetch tax details
        $sql = "SELECT * FROM taxes WHERE id='$tax_id'";
        $result = $conn->query($sql);
        $tax = $result->fetch_assoc();

        // Fetch user details
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT * FROM users WHERE id='$user_id'";
        $result = $conn->query($sql);
        $user = $result->fetch_assoc();

        // Generate PDF
        class PDF extends FPDF
        {
            function Header()
            {
                $this->SetFont('Arial', 'B', 12);
                $this->Cell(0, 10, 'Grampanchayat SHIYE', 0, 1, 'C');
            }

            function Footer()
            {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
            }
        }

        $pdf = new PDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'Payment Receipt', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Name: ' . $user['full_name'], 0, 1);
        $pdf->Cell(0, 10, 'Email: ' . $user['email'], 0, 1);
        $pdf->Cell(0, 10, 'Tax Type: ' . ucfirst($tax['type']), 0, 1);
        $pdf->Cell(0, 10, 'Amount: ₹' . $tax['amount'], 0, 1);
        $pdf->Cell(0, 10, 'Status: ' . ucfirst($tax['status']), 0, 1);
        $pdf->Output('D', 'receipt.pdf');

        echo "Payment successful! <a href='dashboard.php'>Go back to dashboard</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
