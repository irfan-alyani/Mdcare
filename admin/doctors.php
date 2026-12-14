
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    if ($action === "add") {

        $name = trim($_POST["name"] ?? "");
        $specialty = trim($_POST["specialty"] ?? "");
        $qualification = trim($_POST["qualification"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($name !== "" && $specialty !== "") {

            $stmt = $conn->prepare(
                "INSERT INTO doctors
                (name, specialty, qualification, phone, email)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $name,
                $specialty,
                $qualification,
                $phone,
                $email
            );

            $stmt->execute();
            $stmt->close();

            header("Location: doctors.php?msg=added");
            exit();
        }

    } elseif ($action === "update") {

        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $specialty = trim($_POST["specialty"] ?? "");
        $qualification = trim($_POST["qualification"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($id > 0 && $name !== "" && $specialty !== "") {

            $stmt = $conn->prepare(
                "UPDATE doctors
                 SET name=?, specialty=?, qualification=?,
                     phone=?, email=?
                 WHERE id=?"
            );

            $stmt->bind_param(
                "sssssi",
                $name,
                $specialty,
                $qualification,
                $phone,
                $email,
                $id
            );

            $stmt->execute();
            $stmt->close();

            header("Location: doctors.php?msg=updated");
            exit();
        }

    } elseif ($action === "delete") {

        $id = (int)($_POST["id"] ?? 0);

        if ($id > 0) {
            $stmt = $conn->prepare(
                "DELETE FROM doctors WHERE id=?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }

        header("Location: doctors.php?msg=deleted");
        exit();
    }
}

if (isset($_GET["msg"])) {
    $messages = [
        "added" => "Doctor added successfully!",
        "updated" => "Doctor updated successfully!",
        "deleted" => "Doctor deleted successfully!"
    ];

    $message = $messages[$_GET["msg"]] ?? "";
}

$editDoctor = null;

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM doctors WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editDoctor = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}


$result = $conn->query(
    "SELECT * FROM doctors ORDER BY id DESC"
);

function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Doctor Management - MEDCARE+</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 25px;
}

.container {
    max-width: 1100px;
    margin: auto;
}

h1, h2 {
    color: #087e8b;
}

.box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 3px 12px #0001;
}

input {
    width: 100%;
    padding: 12px;
    margin: 7px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button, .btn {
    background: #087e8b;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
}

.delete {
    background: #dc3545;
}

.edit {
    background: #e5a000;
}

.message {
    background: #d1fae5;
    color: #065f46;
    padding: 12px;
    border-radius: 5px;
}

.table-box {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background: #087e8b;
    color: white;
}

.actions {
    display: flex;
    gap: 6px;
    align-items: center;
}

@media(max-width: 600px) {
    body {
        padding: 12px;
    }
}
</style>
</head>

<body>

<div class="container">

<h1>MEDCARE+ Doctor Management</h1>

<a class="btn" href="dashboard.php">
    Back to Dashboard
</a>

<?php if ($message): ?>
    <p class="message"><?= safe($message) ?></p>
<?php endif; ?>

<div class="box">

<h2><?= $editDoctor ? "Edit Doctor" : "Add New Doctor" ?></h2>

<form method="POST">

<input type="hidden" name="action"
value="<?= $editDoctor ? "update" : "add" ?>">

<?php if ($editDoctor): ?>
<input type="hidden" name="id"
value="<?= (int)$editDoctor["id"] ?>">
<?php endif; ?>

<label>Doctor Name *</label>
<input type="text" name="name" required
value="<?= safe($editDoctor["name"] ?? "") ?>"
placeholder="Enter doctor name">

<label>Specialty *</label>
<input type="text" name="specialty" required
value="<?= safe($editDoctor["specialty"] ?? "") ?>"
placeholder="e.g. Cardiology">

<label>Qualification</label>
<input type="text" name="qualification"
value="<?= safe($editDoctor["qualification"] ?? "") ?>"
placeholder="e.g. MBBS, FCPS">

<label>Phone</label>
<input type="text" name="phone"
value="<?= safe($editDoctor["phone"] ?? "") ?>"
placeholder="Enter phone number">

<label>Email</label>
<input type="email" name="email"
value="<?= safe($editDoctor["email"] ?? "") ?>"
placeholder="Enter email address">

<button type="submit">
<?= $editDoctor ? "Update Doctor" : "Add Doctor" ?>
</button>

<?php if ($editDoctor): ?>
<a class="btn" href="doctors.php">Cancel</a>
<?php endif; ?>

</form>

</div>

<div class="box">

<h2>All Doctors</h2>

<div class="table-box">

<table>

<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Specialty</th>
<th>Qualification</th>
<th>Phone</th>
<th>Email</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php if ($result && $result->num_rows > 0): ?>

<?php while ($doctor = $result->fetch_assoc()): ?>

<tr>

<td><?= (int)$doctor["id"] ?></td>
<td><?= safe($doctor["name"]) ?></td>
<td><?= safe($doctor["specialty"]) ?></td>
<td><?= safe($doctor["qualification"]) ?></td>
<td><?= safe($doctor["phone"]) ?></td>
<td><?= safe($doctor["email"]) ?></td>

<td>
<div class="actions">

<a class="btn edit"
href="doctors.php?edit=<?= (int)$doctor["id"] ?>">
Edit
</a>

<form method="POST"
onsubmit="return confirm('Delete this doctor?');">

<input type="hidden" name="action" value="delete">

<input type="hidden" name="id"
value="<?= (int)$doctor["id"] ?>">

<button class="delete" type="submit">
Delete
</button>

</form>

</div>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="7">No doctors found.</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>
</div>

</div>

</body>
</html>

<?php $conn->close(); ?>
