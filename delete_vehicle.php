
<?php
require_once 'includes/auth.php';
require_role(['admin', 'operator']);

include 'DatabaseConnection.php';

if (isset($_POST['delete'])) {

    $id = (int) $_POST['vehicle_id'];

    if ($id <= 0) {
        die("Invalid Vehicle ID!");
    }

    // CHECK IF VEHICLE HAS SERVICE HISTORY
    $check = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM service_jobs
         WHERE vehicle_id = ?"
    );

    $check->bind_param("i", $id);
    $check->execute();

    $result = $check->get_result()->fetch_assoc();

    if ($result['total'] > 0) {
        echo "Cannot delete vehicle because it has service history.";
        exit();
    }

    // DELETE VEHICLE
    $stmt = $conn->prepare(
        "DELETE FROM vehicles WHERE vehicle_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: vehicles.php");
    exit();
}
?>
