
<?php
require_once 'includes/auth.php';
require_role(['admin', 'operator']);

include 'DatabaseConnection.php';

if (!isset($_GET['id'])) {
    header("Location: vehicles.php");
    exit();
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    header("Location: vehicles.php");
    exit();
}

// GET SELECTED VEHICLE
$stmt = $conn->prepare("
    SELECT * FROM vehicles
    WHERE vehicle_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$vehicle = $stmt->get_result()->fetch_assoc();

if (!$vehicle) {
    die("Vehicle not found.");
}

// UPDATE VEHICLE
if (isset($_POST['update'])) {

    $plate = trim($_POST['plate_number']);
    $make = trim($_POST['make']);
    $model = trim($_POST['model']);
    $year = !empty($_POST['year']) ? (int) $_POST['year'] : null;
    $odometer = (int) $_POST['odometer'];

    if ($plate === '' || $make === '' || $model === '' || $odometer < 0) {
        $error = "Please enter valid vehicle information.";
    } else {

        $stmt = $conn->prepare("
            UPDATE vehicles
            SET plate_number = ?,
                make = ?,
                model = ?,
                year = ?,
                odometer = ?
            WHERE vehicle_id = ?
        ");

        $stmt->bind_param(
            "sssiii",
            $plate,
            $make,
            $model,
            $year,
            $odometer,
            $id
        );

        if ($stmt->execute()) {
            header("Location: vehicles.php");
            exit();
        } else {
            $error = "Update failed. Check the plate number.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Vehicle</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="main">
    <div class="card">

        <h2>Edit Vehicle</h2>
        <br>

        <?php if (isset($error)) { ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="POST">

            <input type="text" name="plate_number"
                value="<?php echo htmlspecialchars($vehicle['plate_number']); ?>"
                required>

            <input type="text" name="make"
                value="<?php echo htmlspecialchars($vehicle['make']); ?>"
                required>

            <input type="text" name="model"
                value="<?php echo htmlspecialchars($vehicle['model']); ?>"
                required>

            <input type="number" name="year"
                value="<?php echo htmlspecialchars($vehicle['year'] ?? ''); ?>">

            <input type="number" name="odometer"
                value="<?php echo htmlspecialchars($vehicle['odometer']); ?>"
                min="0" required>

            <br><br>

            <button type="submit" name="update">
                Update Vehicle
            </button>

            <a href="vehicles.php">Cancel</a>

        </form>

    </div>
</div>

</body>
</html>
