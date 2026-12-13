
<?php
require_once 'includes/auth.php';
require_role(['admin', 'operator']);

include 'DatabaseConnection.php';

if (!isset($_GET['id'])) {
    header("Location: mechanics.php");
    exit();
}

$id = (int) $_GET['id'];

if ($id <= 0) {
    header("Location: mechanics.php");
    exit();
}

// GET SELECTED MECHANIC
$stmt = $conn->prepare("
    SELECT * FROM mechanics
    WHERE mechanic_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$mechanic = $stmt->get_result()->fetch_assoc();

if (!$mechanic) {
    die("Mechanic not found!");
}

$error = "";

// UPDATE MECHANIC
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if ($name === '') {
        $error = "Please enter the mechanic's name.";
    } else {

        $stmt = $conn->prepare("
            UPDATE mechanics
            SET name = ?, phone = ?
            WHERE mechanic_id = ?
        ");

        $stmt->bind_param("ssi", $name, $phone, $id);

        if ($stmt->execute()) {
            header("Location: mechanics.php");
            exit();
        } else {
            $error = "Failed to update mechanic.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mechanic</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="main">
    <div class="card">

        <h2>Edit Mechanic</h2>
        <br>

        <?php if ($error != "") { ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="POST">

            <input type="text" name="name"
                value="<?php echo htmlspecialchars($mechanic['name']); ?>"
                required>

            <input type="text" name="phone"
                value="<?php echo htmlspecialchars($mechanic['phone'] ?? ''); ?>">

            <br><br>

            <button type="submit" name="update">
                Update Mechanic
            </button>

            <a href="mechanics.php">Cancel</a>

        </form>

    </div>
</div>

</body>
</html>
