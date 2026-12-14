
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$totalResult = $conn->query(
    "SELECT COUNT(*) AS total FROM appointments"
);
$totalAppointments = $totalResult->fetch_assoc()["total"];

$pendingResult = $conn->query(
    "SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'"
);
$pendingAppointments = $pendingResult->fetch_assoc()["total"];

$approvedResult = $conn->query(
    "SELECT COUNT(*) AS total FROM appointments WHERE status='Approved'"
);
$approvedAppointments = $approvedResult->fetch_assoc()["total"];

$patientResult = $conn->query(
    "SELECT COUNT(DISTINCT email) AS total FROM appointments"
);
$totalPatients = $patientResult->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MEDCARE+ Admin Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        header {
            background: #087e8b;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h2 {
            margin: 0;
        }

        .container {
            padding: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #0001;
        }

        .card h3 {
            color: #555;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            color: #087e8b;
        }

        a {
            display: inline-block;
            background: #087e8b;
            color: white;
            padding: 12px 18px;
            margin: 10px 8px 0 0;
            border-radius: 6px;
            text-decoration: none;
        }

        a:hover {
            background: #05616b;
        }

        .logout {
            background: #d94343;
        }
    </style>
</head>

<body>

<header>
    <h2>MEDCARE+ Admin Panel</h2>

    <span>
        Welcome,
        <?= htmlspecialchars($_SESSION["admin_username"]) ?>
    </span>
</header>

<div class="container">

    <h2>Dashboard Overview</h2>

    <div class="cards">

        <div class="card">
            <h3>Total Appointments</h3>
            <div class="number"><?= $totalAppointments ?></div>
        </div>

        <div class="card">
            <h3>Total Patients</h3>
            <div class="number"><?= $totalPatients ?></div>
        </div>

        <div class="card">
            <h3>Pending Appointments</h3>
            <div class="number"><?= $pendingAppointments ?></div>
        </div>

        <div class="card">
            <h3>Approved Appointments</h3>
            <div class="number"><?= $approvedAppointments ?></div>
        </div>

    </div>

    <h2 style="margin-top:40px;">Manage System</h2>

    <a href="appointments.php">Manage Appointments</a>
    <a href="doctors.php">Manage Doctors</a>

    <a href="../index.php">Visit Website</a>

    <a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>
