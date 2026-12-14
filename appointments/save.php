
<?php

include "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = ($_POST["age"] ?? "") !== ""
        ? (int)$_POST["age"]
        : null;

    $department = trim($_POST["department"] ?? "");
    $doctor = trim($_POST["doctor"] ?? "");
    $date = $_POST["date"] ?? "";
    $time = trim($_POST["time"] ?? "");
    $reason = trim($_POST["reason"] ?? "");

    if (
        $name == "" || $email == "" || $phone == "" ||
        $department == "" || $doctor == "" ||
        $date == "" || $time == ""
    ) {
        die("Please fill all required fields.");
    }

    $sql = "INSERT INTO appointments
    (name, email, phone, age, department, doctor,
    appointment_date, appointment_time, reason)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database query preparation failed.");
    }

    $stmt->bind_param(
        "sssisssss",
        $name,
        $email,
        $phone,
        $age,
        $department,
        $doctor,
        $date,
        $time,
        $reason
    );

    if ($stmt->execute()) {

        echo "<h2>Appointment Booked Successfully!</h2>";
        echo "<p>Your appointment request has been submitted.</p>";
        echo "<a href='../index.php'>Back to Home</a>";

    } else {

        echo "Appointment could not be saved. Please try again.";

    }

    $stmt->close();

} else {

    header("Location: ../index.php");
    exit();

}

$conn->close();

?>
