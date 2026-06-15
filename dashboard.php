<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'grampanchayat');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT DISTINCT type, MAX(id) as id, amount, status FROM taxes WHERE user_id='$user_id' GROUP BY type";
$result = $conn->query($sql);

$taxes = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $taxes[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h1 class="mt-5">Welcome to Grampanchayat SHIYE</h1>
        <a href="logout.php" class="btn btn-danger">Logout</a>
        <a href="profile.php" class="btn btn-info">Profile</a>
        <h2 class="mt-4">Your Taxes</h2>
        <ul class="list-group mt-3">
            <?php foreach ($taxes as $tax): ?>
                <li class="list-group-item">
                    <?php echo ucfirst($tax['type']); ?> Tax: ₹<?php echo $tax['amount']; ?> - <?php echo $tax['status']; ?>
                    <?php if ($tax['status'] == 'unpaid'): ?>
                        <form action="payment.php" method="post" style="display:inline;">
                            <input type="hidden" name="tax_id" value="<?php echo $tax['id']; ?>">
                            <button type="submit" class="btn btn-success btn-sm" name="pay">Pay Now</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstraem.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
