<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--ini judul-->
    <title>Mabim Fasilkom 2026</title>
    <link rel="icon" href="aset/img/gambar visualcod.png" />
    <!-- css internal -->
     <!-- <!-- <style>
        *{
         box-sizing: border-box;
         font-family: Arial, helvetica, sans-serif;
        }
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            display:flex;
            align-items: center;
            justify-content: center;
        }
        .login-class {
            background: #fff;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .JUDUL-LOGIN {
            color:red;
        }
     </style> -->
     <css external -->
      <link rel="stylesheet" href="aset/css/style.css" />
</head>
<body>
  <!-- <h1>hello world</h1> 
  <h2></h2>  -->
  <div class="login-class">
    <h2 class="judul-login" style="color: black">LOGIN</h2>
    <form action="login.php" method="post" onsubmit="return validasi();">
        <label for="">USERNAME</label>
        <input type="text" name="username" id="username" />
        <label for="">PASSWORD</label>
        <input type="text" name="password" id="password" /> 

        <div class="error" id="errormsg"></div>

        <input type="submit" value="LOGIN"class="login-button" />
    </form>
  </div>
<script src="aset/js/script.js"></script>
</body>
</html>
<?php

?>