
<?php
require_once 'includes/auth.php';
require_role(['admin', 'operator']);

include 'DatabaseConnection.php';

if (isset($_POST['delete'])) {

    $id = (int) $_POST['mechanic_id'];

    if ($id <= 0) {
        die("Invalid mechanic ID.");
    }

    $check = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM service_jobs
         WHERE mechanic_id = ?"
    );

    $check->bind_param("i", $id);
    $check->execute();

    $result = $check->get_result()->fetch_assoc();

    if ($result['total'] > 0) {
        die("Cannot delete mechanic because they have service records.");
    }

    $stmt = $conn->prepare(
        "DELETE FROM mechanics WHERE mechanic_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: mechanics.php");
    exit();
}
?>
