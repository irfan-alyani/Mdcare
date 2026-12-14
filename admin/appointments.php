
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$message = "";

// Update appointment status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int)($_POST["id"] ?? 0);
    $action = $_POST["action"] ?? "";

    if ($action === "update") {

        $status = $_POST["status"] ?? "";

        if (in_array($status, ["Approved", "Rejected", "Pending"], true)) {

            $stmt = $conn->prepare(
                "UPDATE appointments SET status = ? WHERE id = ?"
            );

            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
            $stmt->close();

            $message = "Appointment status updated successfully!";
        }

    } elseif ($action === "delete") {

        $stmt = $conn->prepare(
            "DELETE FROM appointments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $message = "Appointment deleted successfully!";
    }
}

// Get all appointments
$result = $conn->query(
    "SELECT * FROM appointments ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Appointments - MEDCARE+</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 1200px;
    margin: auto;
}

h1 {
    color: #087e8b;
}

.top {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

a, button {
    padding: 9px 14px;
    border: none;
    border-radius: 5px;
    color: white;
    text-decoration: none;
    cursor: pointer;
}

.back {
    background: #087e8b;
}

.message {
    background: #d1fae5;
    color: #065f46;
    padding: 12px;
    border-radius: 5px;
}

.table-box {
    overflow-x: auto;
    background: white;
    margin-top: 25px;
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background: #087e8b;
    color: white;
}

select {
    padding: 7px;
    margin-bottom: 5px;
}

.update {
    background: #087e8b;
}

.delete {
    background: #dc3545;
}

.status {
    font-weight: bold;
}

form {
    margin: 3px 0;
}
</style>
</head>

<body>

<div class="container">

<div class="top">
    <h1>Manage Appointments</h1>

    <a href="dashboard.php" class="back">
        Back to Dashboard
    </a>
</div>

<?php if ($message): ?>
    <p class="message">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>

<div class="table-box">

<table>

<thead>
<tr>
    <th>ID</th>
    <th>Patient Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Age</th>
    <th>Department</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php if ($result && $result->num_rows > 0): ?>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td><?= (int)$row["id"] ?></td>

<td><?= htmlspecialchars($row["name"]) ?></td>

<td><?= htmlspecialchars($row["email"]) ?></td>

<td><?= htmlspecialchars($row["phone"]) ?></td>

<td><?= htmlspecialchars((string)$row["age"]) ?></td>

<td><?= htmlspecialchars($row["department"]) ?></td>

<td><?= htmlspecialchars($row["doctor"]) ?></td>

<td><?= htmlspecialchars($row["appointment_date"]) ?></td>

<td><?= htmlspecialchars($row["appointment_time"]) ?></td>

<td><?= htmlspecialchars($row["reason"] ?? "") ?></td>

<td class="status">
    <?= htmlspecialchars($row["status"]) ?>
</td>

<td>

<form method="POST">

    <input type="hidden" name="id"
           value="<?= (int)$row["id"] ?>">

    <input type="hidden" name="action"
           value="update">

    <select name="status">
        <option value="Pending"
            <?= $row["status"] === "Pending" ? "selected" : "" ?>>
            Pending
        </option>

        <option value="Approved"
            <?= $row["status"] === "Approved" ? "selected" : "" ?>>
            Approved
        </option>

        <option value="Rejected"
            <?= $row["status"] === "Rejected" ? "selected" : "" ?>>
            Rejected
        </option>
    </select>

    <button type="submit" class="update">
        Update
    </button>

</form>

<form method="POST"
      onsubmit="return confirm('Are you sure you want to delete this appointment?');">

    <input type="hidden" name="id"
           value="<?= (int)$row["id"] ?>">

    <input type="hidden" name="action"
           value="delete">

    <button type="submit" class="delete">
        Delete
    </button>

</form>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="12">
        No appointments found.
    </td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>
</div>

</body>
</html>

<?php
$conn->close();
?>
