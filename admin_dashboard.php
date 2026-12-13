
<?php
require_once 'includes/auth.php';
require_role(['admin']);

include 'DatabaseConnection.php';

$admin_name = $_SESSION['name'] ?? 'Admin';


$vehicle_result = $conn->query("SELECT COUNT(*) AS total FROM vehicles");
$total_vehicles = $vehicle_result->fetch_assoc()['total'] ?? 0;


$mechanic_result = $conn->query("SELECT COUNT(*) AS total FROM mechanics");
$total_mechanics = $mechanic_result->fetch_assoc()['total'] ?? 0;


$service_result = $conn->query("SELECT COUNT(*) AS total FROM service_jobs");
$total_services = $service_result->fetch_assoc()['total'] ?? 0;


$pending_result = $conn->query("
    SELECT COUNT(*) AS total
    FROM service_jobs
    WHERE status = 'Pending'
");
$total_pending = $pending_result->fetch_assoc()['total'] ?? 0;


$progress_result = $conn->query("
    SELECT COUNT(*) AS total
    FROM service_jobs
    WHERE status = 'In Progress'
");
$total_in_progress = $progress_result->fetch_assoc()['total'] ?? 0;

$completed_result = $conn->query("
    SELECT COUNT(*) AS total
    FROM service_jobs
    WHERE status = 'Completed'
");
$total_completed = $completed_result->fetch_assoc()['total'] ?? 0;


$maintenance_result = $conn->query("
    SELECT COUNT(*) AS total
    FROM maintenance_schedules
    WHERE status = 'Due'
");
$total_due_maintenance = $maintenance_result->fetch_assoc()['total'] ?? 0;


$recent_jobs = $conn->query("
    SELECT
        sj.job_id,
        sj.service_date,
        sj.service_type,
        sj.status,
        v.plate_number,
        v.make,
        v.model,
        m.name AS mechanic_name
    FROM service_jobs sj
    INNER JOIN vehicles v ON sj.vehicle_id = v.vehicle_id
    LEFT JOIN mechanics m ON sj.mechanic_id = m.mechanic_id
    ORDER BY sj.job_id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Vehicle Maintenance</title>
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

        .recent-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .recent-table th,
        .recent-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .recent-table th {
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

    <a href="admin_dashboard.php" class="active">Dashboard</a>
    <a href="vehicles.php">Vehicles</a>
    <a href="mechanics.php">Mechanics</a>
    <a href="services.php">Service Jobs</a>
    <a href="parts.php">Parts</a>
    <a href="maintenance.php">Maintenance</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h2>
        <p>Admin Dashboard - Overall System Monitoring</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Vehicles</h3>
            <p><?php echo number_format($total_vehicles); ?></p>
        </div>

        <div class="card">
            <h3>Total Mechanics</h3>
            <p><?php echo number_format($total_mechanics); ?></p>
        </div>

        <div class="card">
            <h3>Total Service Jobs</h3>
            <p><?php echo number_format($total_services); ?></p>
        </div>

        <div class="card">
            <h3>Pending Jobs</h3>
            <p><?php echo number_format($total_pending); ?></p>
        </div>

        <div class="card">
            <h3>In Progress Jobs</h3>
            <p><?php echo number_format($total_in_progress); ?></p>
        </div>

        <div class="card">
            <h3>Completed Jobs</h3>
            <p><?php echo number_format($total_completed); ?></p>
        </div>

        <div class="card">
            <h3>Due Maintenance</h3>
            <p><?php echo number_format($total_due_maintenance); ?></p>
        </div>

    </div>

    <div class="card">

        <h3>Recent Service Job Records</h3>
        <br>

        <table class="recent-table">

            <tr>
                <th>Job ID</th>
                <th>Vehicle</th>
                <th>Mechanic</th>
                <th>Service Type</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php if ($recent_jobs->num_rows > 0) { ?>

                <?php while ($job = $recent_jobs->fetch_assoc()) { ?>

                    <tr>
                        <td><?php echo $job['job_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars(
                                $job['plate_number'] . " - " .
                                $job['make'] . " " . $job['model']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $job['mechanic_name'] ?? 'Not Assigned'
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
                    <td colspan="6">No service job records found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
