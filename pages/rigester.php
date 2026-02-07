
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
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=$_POST["na"];
    $email=$_POST["em"];
    $password=$_POST["pa"];
    $sql="INSERT INTO `user`( `name`, `email`, `password`) VALUES ('$name','$email','$password')";
if(mysqli_query($connect,$sql)){
        echo "inserted";

       }else{
        echo "error";
       }
}


?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Registration | Event Planner</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: linear-gradient(135deg, #1f1c2c, #928dab);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }

    .form-box {
      background: #2a2a40;
      padding: 30px;
      border-radius: 15px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.4);
      animation: fadeIn 0.8s ease-in-out;
      color: #fff;
      overflow: hidden;
    }

    .form-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #ffdd57;
    }

    .input-group {
      position: relative;
      margin-top: 22px;
      opacity: 0;
      transform: translateY(30px);
      animation: slideIn 0.8s forwards;
    }

    .input-group:nth-child(1) { animation-delay: 0.2s; }
    .input-group:nth-child(2) { animation-delay: 0.4s; }
    .input-group:nth-child(3) { animation-delay: 0.6s; }
    .input-group:nth-child(4) { animation-delay: 0.8s; }
    .input-group:nth-child(5) { animation-delay: 1s; }
    button { animation-delay: 1.2s; }

    .input-group i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #bbb;
    }

    .input-group input,
    .input-group select,
    .input-group textarea {
      width: 80%;
      padding: 14px 12px 14px 40px;
      border: 1px solid #555;
      border-radius: 10px;
      font-size: 15px;
      background: #1e1e30;
      color: #fff;
      outline: none;
      transition: 0.3s;
    }

    .input-group textarea {
      resize: none;
      min-height: 80px;
    }

    .input-group input:focus,
    .input-group select:focus,
    .input-group textarea:focus {
      border-color: #ff57c1;
      box-shadow: 0 0 12px rgba(255, 87, 193, 0.6);
      background: #2e2e44;
    }

    /* Floating label */
    .input-group label {
      position: absolute;
      left: 40px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
      font-size: 14px;
      pointer-events: none;
      transition: 0.3s;
      background: #2a2a40;
      padding: 0 5px;
    }

    .input-group input:focus + label,
    .input-group input:not(:placeholder-shown) + label,
    .input-group textarea:focus + label,
    .input-group textarea:not(:placeholder-shown) + label,
    .input-group select:focus + label,
    .input-group select:valid + label {
      top: -8px;
      left: 35px;
      font-size: 12px;
      color: #ff57c1;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 14px;
      background: linear-gradient(45deg, #ff57c1, #6a11cb);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
      opacity: 0;
      transform: translateY(30px);
      animation: slideIn 0.8s forwards;
    }

    button:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: #2a2a40;
      padding: 25px;
      border-radius: 15px;
      text-align: center;
      animation: popIn 0.4s ease-in-out;
      color: #fff;
    }

    .modal-content h3 { color: #ffdd57; }
    .close-btn {
      margin-top: 15px;
      padding: 10px 20px;
      background: #ff57c1;
      color: #fff;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    .close-btn:hover { background: #6a11cb; }

    @keyframes popIn {
      from {transform: scale(0.7); opacity: 0;}
      to {transform: scale(1); opacity: 1;}
    }
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
    @keyframes slideIn {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>

  <div class="form-box">
    <h2>Register for Event</h2>
    <form id="eventForm" method="post">
      <div class="input-group">
        <i class="fa fa-user"></i>
        <input type="text" name="fullname" placeholder=" " name="name" required>
        <label>Full Name</label>
      </div>

      <div class="input-group">
        <i class="fa fa-envelope"></i>
        <input type="email" name="email" placeholder=" " name ="email" required>
        <label>Email Address</label>
      </div>

      <div class="input-group">
        <i class="fa fa-phone"></i>
        <input type="tel" name="phone" placeholder=" " name="phone" required>
        <label>Phone Number</label>
      </div>

      <div class="input-group">
        <i class="fa fa-calendar-check"></i>
        <select name="event"name="event" required>
          <option value="" disabled selected hidden></option>
          <option value="wedding">Wedding</option>
          <option value="birthday">Birthday</option>
          <option value="corporate">Corporate Event</option>
          <option value="concert">Concert</option>
        </select>
        <label>Select Event</label>
      </div>

      <div class="input-group">
        <i class="fa fa-comment"></i>
        <textarea name="notes" placeholder=" " name ="notes"></textarea>
        <label>Additional Notes</label>
      </div>

      <button  type="submit" >Register</button>
    </form>
  </div>

  <!-- Success Modal -->
  <div class="modal" id="successModal">
    <div class="modal-content">
      <h3>✅ Registration Successful!</h3>
      <p>Thanks for registering. We’ll contact you soon.</p>
      <button class="close-btn" onclick="closeModal()">Close</button>
    </div>
  </div>

  <script>
    const form = document.getElementById("eventForm");
    const modal = document.getElementById("successModal");

    form.addEventListener("submit", function(e) {
      e.preventDefault();
      modal.style.display = "flex";
      form.reset();
    });

    function closeModal() {
      modal.style.display = "none";
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  </script>

</body>
</html>

