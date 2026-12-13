
<?php
require_once 'includes/auth.php';
require_role(['mechanic']);

include 'DatabaseConnection.php';

$mechanic_name = $_SESSION['name'] ?? 'Mechanic';
$user_id = (int) $_SESSION['user_id'];

$message = "";

// GET MECHANIC ID FROM LOGIN ACCOUNT
$stmt = $conn->prepare("
    SELECT mechanic_id
    FROM mechanics
    WHERE user_id = ?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$mechanic = $stmt->get_result()->fetch_assoc();

if (!$mechanic) {
    die("Mechanic account is not connected to a mechanic record.");
}

$mechanic_id = (int) $mechanic['mechanic_id'];

// UPDATE ASSIGNED JOB STATUS
if (isset($_POST['update_status'])) {

    $job_id = (int) $_POST['job_id'];
    $status = $_POST['status'];

    $allowed_statuses = ['Pending', 'In Progress', 'Completed'];

    if (in_array($status, $allowed_statuses, true)) {

        $stmt = $conn->prepare("
            UPDATE service_jobs
            SET status = ?
            WHERE job_id = ?
            AND mechanic_id = ?
        ");

        $stmt->bind_param("sii", $status, $job_id, $mechanic_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            header("Location: mechanic_jobs.php?updated=1");
            exit();
        } else {
            $message = "No changes made or job not found.";
        }

    } else {
        $message = "Invalid job status.";
    }
}

if (isset($_GET['updated'])) {
    $message = "Service job status updated successfully!";
}

// GET ONLY THIS MECHANIC'S ASSIGNED JOBS
$stmt = $conn->prepare("
    SELECT
        sj.*,
        v.plate_number,
        v.make,
        v.model
    FROM service_jobs sj
    INNER JOIN vehicles v
        ON sj.vehicle_id = v.vehicle_id
    WHERE sj.mechanic_id = ?
    ORDER BY sj.job_id DESC
");

$stmt->bind_param("i", $mechanic_id);
$stmt->execute();

$jobs = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Service Jobs</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: white;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-bottom: 4px solid #3b82f6;
        }

        .header h2 {
            margin: 0 0 5px;
            color: white;
        }

        .header p {
            margin: 0;
            color: #94a3b8;
        }

        .alert {
            padding: 12px 20px;
            background: #d4edda;
            color: #155724;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .status-form select {
            padding: 7px;
        }

        .status-form button {
            padding: 7px 12px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Vehicle Maintenance</h2>

    <a href="mechanic_dashboard.php">Dashboard</a>
    <a href="mechanic_jobs.php" class="active">My Service Jobs</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h2>My Service Jobs</h2>
        <p>Welcome, <?php echo htmlspecialchars($mechanic_name); ?>!</p>
    </div>

    <?php if ($message != "") { ?>
        <div class="alert">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="card">

        <h3>Assigned Service Jobs</h3>
        <br>

        <table width="100%" border="1" cellpadding="10">

            <tr>
                <th>Job ID</th>
                <th>Vehicle</th>
                <th>Service Type</th>
                <th>Date</th>
                <th>Odometer</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($jobs->num_rows > 0) { ?>

                <?php while ($row = $jobs->fetch_assoc()) { ?>

                    <tr>
                        <td><?php echo $row['job_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['plate_number'] . ' - ' .
                                $row['make'] . ' ' . $row['model']
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['service_type']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['service_date']); ?>
                        </td>

                        <td>
                            <?php echo number_format($row['odometer']); ?> km
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['description'] ?? '-'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>
                        </td>

                        <td>
                            <form method="POST" class="status-form">

                                <input type="hidden" name="job_id"
                                    value="<?php echo $row['job_id']; ?>">

                                <select name="status" required>
                                    <option value="Pending"
                                        <?php echo $row['status'] === 'Pending' ? 'selected' : ''; ?>>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        <?php echo $row['status'] === 'In Progress' ? 'selected' : ''; ?>>
                                        In Progress
                                    </option>

                                    <option value="Completed"
                                        <?php echo $row['status'] === 'Completed' ? 'selected' : ''; ?>>
                                        Completed
                                    </option>
                                </select>

                                <button type="submit" name="update_status">
                                    Update
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="8" align="center">
                        No service jobs assigned to you yet.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
