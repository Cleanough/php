<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to PHP</h1>
        <p>Current date: <?php echo date('F j, Y'); ?></p>
        <button id="clickBtn">Click Me</button>
        <p id="message">Button clicked 0 time(s)!</p>
    </div>
    <script src="script.js"></script>
</body>
</html>
