<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Contact Us</h1>

        <?php
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $userMessage = $_POST['message'] ?? '';

            if ($name && $email && $userMessage) {
                $result = sendMail($email, $name, $userMessage);
                $message = $result ? 'Message sent successfully!' : 'Failed to send message.';
            } else {
                $message = 'Please fill in all fields.';
            }
        }

        // Fake mail function
        function sendMail($email, $name, $body) {
            // Simulate sending email
            // In production, use mail() or a library like PHPMailer
            error_log("Email from: $name <$email>");
            error_log("Message: $body");
            return true;
        }
        ?>

        <?php if ($message): ?>
            <p class="status-message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" rows="4" required></textarea>
            <button type="submit">Send Message</button>
        </form>

        <p><a href="index.php">Back to Home</a></p>
    </div>
</body>
</html>