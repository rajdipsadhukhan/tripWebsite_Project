<?php
    if(isset($_POST['name'])){
    $server = "localhost";
    $username = "root";
    $password = "";

    $con = mysqli_connect($server,$username,$password,"trip");

    if(!$con){
        die("connection with this database is failed due to".mysqli_connect_error());
    }
    // echo "Succesfully connected to db";
    $name = $_POST['name'];
    $gender  = $_POST['gender'];
    $age  = $_POST['age'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $desc  = $_POST['desc'];
    
    $sql = "INSERT INTO `trip`.`trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp())";

    if($con->query($sql)==true){
        //echo "Succesfully inserted";
        echo " ";

    }
    else{
        echo "Error:$sql <br>".$con->error;
    }
    $con->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome To Travel Form</title>
    <link rel="stylesheet" href="style.css">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Martel+Sans:wght@200;300;400;600;700;800;900&family=Mozilla+Headline:wght@200..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');
</style>
</head>
<body>
    <img src="https://i.ytimg.com/vi/GkAluH9iq1M/maxresdefault.jpg" alt="AOT" srcset="" class="bg">
    <div class="container">
        <h1>Welcome To Academy Of Technology</h1>
        <p class="para1">Enter your details and submit this form to confirm participation in this trip</p>
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter your name">
            <input type="text" name="age" id="age" placeholder="Enter your age">
            <input type="text" name="gender" id="gender" placeholder="Enter your gender">
            <input type="email" name="email" id="email" placeholder="Enter your email">
            <input type="phone" name="phone" id="phone" placeholder="Enter your phone number">
            <textarea name="desc" id="desc" placeholder="Enter any other information" rows="10" cols="30"></textarea>
            <button class="btn">Submit</button>
            

            
            
        </form>
            <p>Thanks for Submiting the form.</p>
        

    </div>
    
    <script src="script.js"></script>
</body>
</html>
