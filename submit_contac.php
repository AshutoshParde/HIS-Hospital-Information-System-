<?php
// Database configuration
$host = 'localhost'; // Change if your database is on a different host
$db_name = 'datarecord';
$username = 'your_username'; // Your MySQL username
$password = 'your_password'; // Your MySQL password

try {
    // Create a connection to the database
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if form data is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars(trim($_POST['name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $message = htmlspecialchars(trim($_POST['message']));

        // Prepare and execute the SQL statement
        $stmt = $pdo->prepare("INSERT INTO server (name, email, message) VALUES (:name, :email, :message)");
        $stmt->execute(['name' => $name, 'email' => $email, 'message' => $message]);

        // Redirect to a thank you page or the same page with a success message
        header("Location: thank_you.php");
        exit;
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
