
<?php
require_once 'includes/auth.php';
require_role(['admin', 'operator']);

include 'DatabaseConnection.php';

$message = "";

if (!isset($_GET['id'])) {
    header("Location: maintenance.php");
    exit();
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    header("Location: maintenance.php");
    exit();
}

// UPDATE MAINTENANCE SCHEDULE
if (isset($_POST['update_schedule'])) {

    $service_type = trim($_POST['service_type']);

    $interval_km = !empty($_POST['interval_km'])
        ? (int) $_POST['interval_km'] : null;

    $interval_days = !empty($_POST['interval_days'])
        ? (int) $_POST['interval_days'] : null;

    $next_due_odometer = !empty($_POST['next_due_odometer'])
        ? (int) $_POST['next_due_odometer'] : null;

    $next_due_date = !empty($_POST['next_due_date'])
        ? $_POST['next_due_date'] : null;

    if ($service_type === '') {
        $message = "Please enter a maintenance type.";
    } elseif (
        ($interval_km !== null && $interval_km <= 0) ||
        ($interval_days !== null && $interval_days <= 0) ||
        ($next_due_odometer !== null && $next_due_odometer < 0)
    ) {
        $message = "Please enter valid interval and odometer values.";
    } elseif (
        $interval_km === null &&
        $interval_days === null &&
        $next_due_odometer === null &&
        $next_due_date === null
    ) {
        $message = "Please enter at least one interval or due target.";
    } else {

        $stmt = $conn->prepare("
            UPDATE maintenance_schedules
            SET service_type = ?,
                interval_km = ?,
                interval_days = ?,
                next_due_odometer = ?,
                next_due_date = ?
            WHERE schedule_id = ?
        ");

        $stmt->bind_param(
            "siiisi",
            $service_type,
            $interval_km,
            $interval_days,
            $next_due_odometer,
            $next_due_date,
            $id
        );

        if ($stmt->execute()) {
            header("Location: maintenance.php?updated=1");
            exit();
        } else {
            $message = "Failed to update schedule.";
        }
    }
}

// GET SELECTED RECORD
$stmt = $conn->prepare("
    SELECT * FROM maintenance_schedules
    WHERE schedule_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$schedule = $stmt->get_result()->fetch_assoc();

if (!$schedule) {
    die("Maintenance schedule not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Maintenance Schedule</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>Vehicle System</h2>

    <a href="<?php
        echo $_SESSION['role'] === 'admin'
            ? 'admin_dashboard.php'
            : 'dashboard.php';
    ?>">Dashboard</a>

    <a href="vehicles.php">Vehicles</a>
    <a href="mechanics.php">Mechanics</a>
    <a href="services.php">Service Jobs</a>
    <a href="parts.php">Parts</a>
    <a href="maintenance.php" class="active">Maintenance</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h2>Edit Maintenance Schedule</h2>
        <p>Update your maintenance information.</p>
    </div>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <div class="card">

        <form method="POST">

            <label>Maintenance Type</label>
            <input type="text" name="service_type"
                value="<?php echo htmlspecialchars($schedule['service_type']); ?>"
                required>

            <label>Interval KM</label>
            <input type="number" name="interval_km"
                value="<?php echo htmlspecialchars($schedule['interval_km'] ?? ''); ?>"
                min="1">

            <label>Interval Days</label>
            <input type="number" name="interval_days"
                value="<?php echo htmlspecialchars($schedule['interval_days'] ?? ''); ?>"
                min="1">

            <label>Next Due Odometer</label>
            <input type="number" name="next_due_odometer"
                value="<?php echo htmlspecialchars($schedule['next_due_odometer'] ?? ''); ?>"
                min="0">

            <label>Next Due Date</label>
            <input type="date" name="next_due_date"
                value="<?php echo htmlspecialchars($schedule['next_due_date'] ?? ''); ?>">

            <br><br>

            <button type="submit" name="update_schedule">
                Update Schedule
            </button>

            <a href="maintenance.php">Cancel</a>

        </form>

    </div>

</div>

</body>
</html>
