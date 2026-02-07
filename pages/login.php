<?php
$host="localhost";
$username="root";
$pass="";
$dbname="batool";
$connect=mysqli_connect($host,$username,$pass,$dbname);
if(!$connect){
    echo "error";
}else{
    echo"connected";
}

$message ="";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email=$_POST["email"];
      $password=$_POST["password"];


      $sql="SELECT * FROM `user` WHERE email = '$email' AND password='$password'";
      $result = mysqli_query($connect,$sql);
      if(mysqli_num_rows($result) > 0){
    header("Location: vision/Website_frontend/vision%20project/index1.php");
    exit;   // <— stop script after redirect
} else {
    $message = "no matching user";
    echo "<script>alert('$message');</script>";
}

}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    /* --- Reset & Base --- */
    *{
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background-image:url(2.jpg);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* --- Form Card --- */
    .form-container {
        background: #fff;
        padding: 40px 30px;
        width: 450px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
        text-transform: capitalize;
    }

    /* --- Field Layout --- */
   .form-group {
    margin-bottom: 20px;
    text-align: left;      /* optional */
    display: block;        /* or simply remove display:flex */
}

    label {
        display: inline-block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #444;
    }

    
    input[type="email"],
    input[type="password"]{
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: border 0.3s;
    }

    input:focus {
        outline: none;
        border-color: #5563DE;
        box-shadow: 0 0 5px rgba(85,99,222,0.5);
    }

    /* --- Button --- */
    button {
        width: 100%;
        padding: 12px;
        background: #5563DE;
        color: #fff;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background: #3f4bb8;
    }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>LOGIN FORM</h2>
    <form action="" method="post">

  <div class="form-group">
    <label for="email">EMAIL</label>
    <input id="email" type="email" name="email" required>
  </div>

  <div class="form-group">
    <label for="password">PASSWORD</label>
    <input id="password" type="password"name ="password" required>
  </div>

  <button class="Submit">SIGN IN</button>
</form>

    </div>
    
</body>
</html>