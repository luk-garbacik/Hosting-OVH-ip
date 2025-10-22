<?php
$localIP = $_SERVER['REMOTE_ADDR'];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Twoje IP</title>
<style>
  body {
    font-family: Arial, sans-serif;
    text-align: center;
    margin-top: 50px;
  }
  .ip-box {
    font-size: 24px;
    color: white;
    background: #000082;
    width: 50%;
    height: 50px;
    margin: 20px auto;
    text-align: center;
    line-height: 50px;
    text-decoration: underline;
    border-radius: 8px;
  }
  h1 {
    color: #00008B;
  }
</style>
</head>
<body>
  <h1>Twoje IP w sieci lokalnej:</h1>
  <div class="ip-box"><?php echo htmlspecialchars($localIP); ?></div>

  <h1>Twoje zewnetrzne IP:</h1>
  <div class="ip-box" id="public-ip">Ladowanie...</div>

  <script>
    fetch('https://api.ipify.org?format=json')
      .then(response => response.json())
      .then(data => {
        document.getElementById('public-ip').textContent = data.ip;
      })
      .catch(error => {
        document.getElementById('public-ip').textContent = 'Nie udalo siê pobrac IP';
        console.error('B³¹d pobierania IP:', error);
      });
  </script>
</body>
</html>
