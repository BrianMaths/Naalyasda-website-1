<form action="process_form.php" method="post">
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    Message: <textarea name="message" required></textarea>
    <button type="submit">Submit</button>
</form>
<?php
include 'db_connect.php';
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$stmt = $connection->prepare("INSERT INTO contacts (name, email, message) VALUES (?,
    ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);
if ($stmt->execute()) {
    echo "Form submitted successfully.";
} else {
    echo "Error: " . $stmt->error;
} 
?>
$stmt->close(); 
$connection->close();
