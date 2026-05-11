<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Website</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #0f172a;
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .container {
            max-width: 700px;
        }

        h1 {
            font-size: 50px;
            margin-bottom: 20px;
            color: #38bdf8;
        }

        p {
            font-size: 18px;
            line-height: 1.8;
            margin-bottom: 30px;
            color: #cbd5e1;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #38bdf8;
            color: black;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0ea5e9;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Welcome to Our Car Rental Website</h1>

        <p>
            Find and rent reliable cars quickly and easily.
            Our platform allows users to browse available vehicles,
            book rentals, and manage reservations with ease.
            Whether you need a car for business, travel, or daily use,
            we provide affordable and convenient rental services.
        </p>

        <a href="login.php" class="btn">Login</a>
    </div>

</body>
</html>