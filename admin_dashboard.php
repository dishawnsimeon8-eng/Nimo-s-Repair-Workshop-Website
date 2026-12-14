<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once __DIR__ . '/config.php';

$result = $conn->query(
    "SELECT name, email, phone, service, message
     FROM appointments"
);

if (!$result) {
    die("Could not load appointments.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <main>
        <h1>Workshop Admin Dashboard</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
        </p>

        <p>Total appointments: <?php echo $result->num_rows; ?></p>

        <a href="admin_logout.php">Logout</a>

        <h2>Customer Appointments</h2>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($appointment = $result->fetch_assoc()): ?>
                <article>
                    <h3>
                        <?php echo htmlspecialchars($appointment['name']); ?>
                    </h3>

                    <p>Email:
                        <?php echo htmlspecialchars($appointment['email']); ?>
                    </p>

                    <p>Phone:
                        <?php echo htmlspecialchars($appointment['phone']); ?>
                    </p>

                    <p>Service:
                        <?php echo htmlspecialchars($appointment['service']); ?>
                    </p>

                    <p>Problem:
                        <?php echo nl2br(htmlspecialchars($appointment['message'])); ?>
                    </p>

                    <hr>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No appointments have been submitted yet.</p>
        <?php endif; ?>
        <div class="dashboard">

    <div class="sidebar">
        <h2>Nimo's Repair Workshop</h2>
        <a href="admin_dashboard.php" class="active">Dashboard</a>
        <a href="admin_logout.php">Logout</a>
    </div>

    <div class="main-content">

        <div class="topbar">
            <h1>Admin Dashboard</h1>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="appointments">
            <h2>Customer Appointments</h2>

            <div class="table-wrapper">
                <!-- Put your existing PHP appointments table here -->
            </div>
        </div>

    </div>
</div>
    </main>
</body>
</html>
