<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "knowme_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$undertone = $_POST['undertone'];
$hair_porosity = $_POST['hair_porosity'];

$sql = "INSERT INTO users_feedback (name, email, undertone, hair_porosity)
        VALUES ('$name', '$email', '$undertone', '$hair_porosity')";

if ($conn->query($sql) === TRUE) {
  $message = "Thank you, " . htmlspecialchars($name) . "! Your preferences have been saved successfully 🤍";
} else {
  $message = "Error: " . $conn->error;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>KNOW.ME | Saved</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap">
  <style>
    body {
      background-image: url(Bg.jpg);
      background-size: cover;
      background-attachment: fixed;
      font-family: "Cairo", sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .card {
      background-color: #fff;
      text-align: center;
      padding: 40px 60px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      color: #805f49;
      animation: fadeIn 0.9s ease;
    }

    .card h2 {
      margin-bottom: 20px;
      font-size: 28px;
    }

    .card p {
      font-size: 18px;
      opacity: 0.85;
    }

    a {
      display: inline-block;
      margin-top: 25px;
      text-decoration: none;
      background-color: linen;
      color: #805f49;
      padding: 10px 25px;
      border-radius: 10px;
      transition: 0.3s ease;
      font-weight: 600;
    }

    a:hover {
      background-color: #805f49;
      color: white;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(10px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="card">
    <h2><?= $message ?></h2>
    <p>We appreciate you taking the time to share your results 💫</p>
    <a href="index.html">Back to Home</a>
  </div>
</body>
</html>