<?php
$host     = "localhost";
$username = "root";
$pass     = "";
$dbname   = "batool";
$connect  = mysqli_connect($host,$username,$pass,$dbname);

$message = "";

if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $email    = $_POST["email"];
    $password = $_POST["password"];

    $sql    = "SELECT * FROM `user` WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($connect,$sql);

    if(mysqli_num_rows($result) > 0){
        // ✅ Redirect if user exists
        header("Location:vision/pages");
        exit;
    } else {
        $message = "No matching user";
        echo "<script>alert('$message');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Secure Access</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ---------- Base ---------- */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}
body{
    /* background:linear-gradient(135deg,#0f2027,#203a43,#2c5364); */
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

/* ---------- Form Box ---------- */
.form-box{
    background:#1e1e2e;
    padding:40px 30px;
    border-radius:15px;
    width:100%;
    max-width:380px;
    color:#fff;
    box-shadow:0 8px 25px rgba(0,0,0,0.4);
    text-align:center;
}
.form-box h2{
    margin-bottom:25px;
    color:#ffdd57;
}

/* ---------- Inputs ---------- */
.input-group{
    margin-bottom:20px;
    text-align:left;
}
.input-group label{
    display:block;
    margin-bottom:6px;
    color:#ccc;
    font-weight:600;
}
.input-group input{
    width:100%;
    padding:12px;
    border:1px solid #555;
    border-radius:10px;
    background:#12121d;
    color:#fff;
    outline:none;
    transition:.3s;
}
.input-group input:focus{
    border-color:#57ffa0;
    box-shadow:0 0 12px rgba(87,255,160,0.6);
}

/* ---------- Button ---------- */
button{
    width:100%;
    padding:14px;
    margin-top:5px;
    background:linear-gradient(45deg,#57ffa0,#00c6ff);
    color:#fff;
    font-size:16px;
    font-weight:bold;
    border:none;
    border-radius:10px;
    cursor:pointer;
    transition:.3s;
}
button:hover{
    transform:scale(1.05);
    box-shadow:0 4px 15px rgba(0,0,0,0.4);
}

/* ---------- Extra links ---------- */
.extra-links{
    margin-top:15px;
    font-size:14px;
}
.extra-links a{
    color:#57ffa0;
    text-decoration:none;
}
.extra-links a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>
    <div class="form-box">
        <h2>LOGIN FORM</h2>

        <!-- ✅ give the form an ID for JavaScript -->
        <form id="loginForm" method="post">

            <div class="input-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button type="submit">SIGN IN</button>

            <div class="extra-links">
                <a href="#">Forgot password?</a>
            </div>
        </form>
    </div>

<script>
// ---------- Simple JS Example ----------
// Show a quick effect after submit without blocking PHP redirect
document.getElementById("loginForm").addEventListener("submit",function(){
    // For example: add a quick button animation
    document.querySelector("button").style.opacity="0.7";
});
</script>
</body>
</html>
