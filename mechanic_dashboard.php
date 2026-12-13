
<?php
require_once 'includes/auth.php';
require_role(['mechanic']);

include 'DatabaseConnection.php';

$mechanic_name = $_SESSION['name'] ?? 'Mechanic';
$user_id = $_SESSION['user_id'];

// Get the mechanic record connected to the logged-in account
$stmt = $conn->prepare(
    "SELECT mechanic_id FROM mechanics WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$mechanic = $stmt->get_result()->fetch_assoc();

if (!$mechanic) {
    die("Mechanic account is not connected to a mechanic record.");
}

$mechanic_id = $mechanic['mechanic_id'];

// Get assigned job statistics
$stmt = $conn->prepare("
    SELECT
        COUNT(*) AS total_jobs,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_jobs,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed_jobs,
        SUM(CASE WHEN status IN ('Pending', 'In Progress') THEN 1 ELSE 0 END) AS assigned_jobs
    FROM service_jobs
    WHERE mechanic_id = ?
");

$stmt->bind_param("i", $mechanic_id);
$stmt->execute();

$stats = $stmt->get_result()->fetch_assoc();

$total_jobs = $stats['total_jobs'] ?? 0;
$pending_jobs = $stats['pending_jobs'] ?? 0;
$completed_jobs = $stats['completed_jobs'] ?? 0;
$assigned_jobs = $stats['assigned_jobs'] ?? 0;

// Get the mechanic's assigned service jobs
$stmt = $conn->prepare("
    SELECT
        sj.job_id,
        sj.service_date,
        sj.service_type,
        sj.status,
        v.plate_number,
        v.make,
        v.model
    FROM service_jobs sj
    INNER JOIN vehicles v ON sj.vehicle_id = v.vehicle_id
    WHERE sj.mechanic_id = ?
    ORDER BY sj.job_id DESC
    LIMIT 5
");

$stmt->bind_param("i", $mechanic_id);
$stmt->execute();

$jobs = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mechanic Dashboard - Vehicle Maintenance</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .main .header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            border-bottom: 4px solid #3b82f6;
        }

        .main .header h2 {
            margin: 0 0 5px 0;
            color: #ffffff;
            font-size: 24px;
        }

        .main .header p {
            margin: 0;
            color: #94a3b8;
            font-size: 14px;
        }

        .jobs-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .jobs-table th,
        .jobs-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .jobs-table th {
            background: #1e293b;
            color: white;
        }

        .status {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Vehicle Maintenance</h2>

    <a href="mechanic_dashboard.php" class="active">Dashboard</a>
    <a href="mechanic_jobs.php">My Service Jobs</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($mechanic_name); ?>!</h2>
        <p>Mechanic Dashboard</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Assigned Jobs</h3>
            <p><?php echo number_format($assigned_jobs); ?></p>
        </div>

        <div class="card">
            <h3>Pending Jobs</h3>
            <p><?php echo number_format($pending_jobs); ?></p>
        </div>

        <div class="card">
            <h3>Completed Jobs</h3>
            <p><?php echo number_format($completed_jobs); ?></p>
        </div>

        <div class="card">
            <h3>Total Jobs</h3>
            <p><?php echo number_format($total_jobs); ?></p>
        </div>

    </div>

    <div class="card">
        <h3>My Assigned Service Jobs</h3>
        <br>

        <table class="jobs-table">
            <tr>
                <th>Vehicle</th>
                <th>Service</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php if ($jobs->num_rows > 0) { ?>

                <?php while ($job = $jobs->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars(
                                $job['plate_number'] . " - " .
                                $job['make'] . " " . $job['model']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($job['service_type']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($job['service_date']); ?>
                        </td>

                        <td class="status">
                            <?php echo htmlspecialchars($job['status']); ?>
                        </td>
                    </tr>
                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="4">No assigned service jobs yet.</td>
                </tr>

            <?php } ?>

        </table>

        <br>
        <a href="mechanic_jobs.php">View All My Service Jobs</a>
    </div>

</div>

</body>
</html>
