<?php
// Run once from the project directory: php scripts/create_admin.php
require_once __DIR__ . '/../config/database.php';

function askValue(string $prompt): string {
    echo $prompt;
    return trim((string) fgets(STDIN));
}

$username = askValue("New admin username: ");
echo "New admin password: ";
$password = trim((string) fgets(STDIN));

if ($username === "" || strlen($password) < 10) {
    fwrite(STDERR, "Username is required and password must be at least 10 characters.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    "INSERT INTO admins (username, password) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE password = VALUES(password)"
);
$stmt->bind_param("ss", $username, $hash);

if (!$stmt->execute()) {
    fwrite(STDERR, "Could not create admin account.\n");
    exit(1);
}

echo "Admin account created/updated successfully. Remove this script from the server after use.\n";
$stmt->close();
$conn->close();
?>
