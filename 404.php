<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 - Page Not Found</title>
<style>
body {
margin:0;
padding:0;
font-family:Arial,sans-serif;
background:#0f172a;
color:white;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
text-align:center;
}
.container {
max-width:600px;
padding:20px;
}
h1 {
font-size:100px;
margin:0;
color:#38bdf8;
}
p {
font-size:20px;
margin:15px 0 25px;
color:#cbd5e1;
}
a {
background:#38bdf8;
padding:12px 24px;
border-radius:6px;
text-decoration:none;
color:black;
font-weight:bold;
}
a:hover {
background:#0ea5e9;
}
</style>
</head>
<body>
<div class="container">
<h1>404</h1>
<p>The page you are looking for does not exist.</p>
<a href="index.php">Go Back Home</a>
</div>
</body>
</html>
