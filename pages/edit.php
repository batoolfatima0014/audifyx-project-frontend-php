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
$id = $_GET['id'];
$result = mysqli_query($connect, SELECT * FROM `booking` WHERE id =$id);
$row =mysqli_fetch_assoc($result);

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $fullname=$_POST["name"];
     $email=$_POST["email"];
      $phonenumber=$_POST["phone"];
       $eventdate=$_POST["date"];
        $eventtype=$_POST["eventtype"];
        $additionalcomment=$_POST["notes"];

$query ="UPDATE `booking` SET `id`='[value-1]',`fullname`='[value-2]',`email`='[value-3]',`phonenumber`='[value-4]',`eventdate`='[value-5]',`eventtype`='[value-6]',`additionalcomment`='[value-7]' WHERE 1"
}
?>