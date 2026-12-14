<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require_once __DIR__ . '/config.php';

$result = $conn->query(
    "SELECT name, email, phone, address, service, message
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
    <title>Admin Dashboard - Nimo's Repair Workshop</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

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

        <p class="welcome">
            Welcome,
            <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!
        </p>

        <div class="cards">
            <div class="card">
                <h3>Total Appointments</h3>
                <p><?php echo $result->num_rows; ?></p>
            </div>
        </div>

        <div class="appointments">
            <h2>Customer Appointments</h2>

            <?php if ($result->num_rows > 0): ?>

                <div class="appointment-list">

                    <?php while ($appointment = $result->fetch_assoc()): ?>

                        <article class="appointment-card">

                            <h3>
                                <?php echo htmlspecialchars($appointment['name']); ?>
                            </h3>

                            <p><strong>Email:</strong>
                                <?php echo htmlspecialchars($appointment['email']); ?>
                            </p>

                            <p><strong>Phone:</strong>
                                <?php echo htmlspecialchars($appointment['phone']); ?>
                            </p>
                            
                            <p><strong>Address:</strong>
                                <?php echo htmlspecialchars($appointment['address'] ?? 'Not provided'); ?>
                             </p>

                            <p><strong>Service:</strong>
                                <?php echo htmlspecialchars($appointment['service']); ?>
                            </p>

                            <p><strong>Problem:</strong><br>
                                <?php echo nl2br(htmlspecialchars($appointment['message'])); ?>
                            </p>

                        </article>

                    <?php endwhile; ?>

                </div>

            <?php else: ?>

                <p>No appointments have been submitted yet.</p>

            <?php endif; ?>

        </div>

    </div>
</div>

</body>
</html>
