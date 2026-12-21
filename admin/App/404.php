<?php
// Redirect to dashboard after 5 seconds
header("Refresh: 5; url=/admin/dashboard.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 Not Found</title>
    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
        }
        .container {
            background: #fff;
            display: inline-block;
            padding: 40px 60px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        h1 {
            font-size: 72px;
            color: #dc3545;
            margin-bottom: 10px;
        }
        p {
            font-size: 20px;
            color: #333;
        }
        .redirect {
            margin-top: 20px;
            color: #6c757d;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>Page Not Found</p>
        <div class="redirect">
            Redirecting to <a href="/admin/dashboard.php">Dashboard</a> in 5 seconds...
        </div>
    </div>
</body>
</html>S