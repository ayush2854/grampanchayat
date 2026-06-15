<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'grampanchayat');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle search query
$search_query = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM users WHERE role='user' AND full_name LIKE '%$search_query%'";

$result = $conn->query($sql);
$users = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

if (isset($_POST['update_tax'])) {
    $user_id = $_POST['user_id'];
    $type = $_POST['type'];
    $amount = (int)$_POST['amount'];

    // Check if tax already exists for user and type
    $check_sql = "SELECT * FROM taxes WHERE user_id='$user_id' AND type='$type'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        // Update existing tax entry
        $update_sql = "UPDATE taxes SET amount='$amount', status='unpaid' WHERE user_id='$user_id' AND type='$type'";
        if ($conn->query($update_sql) === TRUE) {
            echo "Tax updated successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        // Insert new tax entry
        $insert_sql = "INSERT INTO taxes (user_id, type, amount, status) VALUES ('$user_id', '$type', '$amount', 'unpaid')";
        if ($conn->query($insert_sql) === TRUE) {
            echo "Tax added successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
    <div class="container">
        <h1 class="mt-5">Admin Dashboard</h1>
        <a href="logout.php" class="btn btn-danger">Logout</a>
        <h2 class="mt-4">Registered Users</h2>
        <form class="form-inline my-2 my-lg-0" method="get" action="admin.php">
            <input class="form-control mr-sm-2" type="search" placeholder="Search by name" aria-label="Search" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>
        <ul class="list-group mt-3">
            <?php foreach ($users as $user): ?>
                <li class="list-group-item">
                    <?php echo $user['full_name']; ?> (<?php echo $user['email']; ?>)
                    <form action="admin.php" method="post" style="display:inline;">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <label for="type">Tax Type:</label>
                        <select name="type" class="form-control" required>
                            <option value="water">Water</option>
                            <option value="home">Home</option>
                        </select>
                        <label for="amount">Amount:</label>
                        <input type="number" name="amount" class="form-control" required>
                        <button type="submit" class="btn btn-primary btn-sm" name="update_tax">Update Tax</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.amazonaws.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
