<form action="process_contact.php" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required><br><br>
    
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required><br><br>
    
    <label for="message">Message:</label><br>
    <textarea id="message" name="message" rows="4" cols="50" required></textarea><br><br>
    
    <input type="submit" value="Submit">
</form>
<?php
include 'db_connect.php';
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];
$stmt = $connection->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);
if ($stmt->execute()) {
    echo "Contact information submitted successfully.";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$connection->close();
?> 


