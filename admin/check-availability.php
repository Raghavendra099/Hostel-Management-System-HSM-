<?php
    require_once("../includes/dbconn.php");
    
    if(!empty($_POST["emailid"])) {
        $email= $_POST["emailid"];
        
        // First check if it's a valid Gmail format
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email)) {
            echo "<span style='color:red'>Please enter a valid Gmail address ending with @gmail.com</span>";
        } 
        // Then check general email format
        else if (filter_var($email, FILTER_VALIDATE_EMAIL)===false) {
            echo "error : You did not enter a valid email.";
        } else {
            $result ="SELECT count(*) FROM userRegistration WHERE email=?";
            $stmt = $mysqli->prepare($result);
            $stmt->bind_param('s',$email);
            $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    if($count>0){
    echo "<span style='color:red'> Email already exist .</span>";
        } else {
            echo "<span style='color:green'> Email available for registration .</span>";
        }
     }
    }

    // Check registration number availability for room booking
    if(!empty($_POST["regno"])) {
        $regno = $_POST["regno"];
        $result = "SELECT count(*) FROM registration WHERE regno=?";
        $stmt = $mysqli->prepare($result);
        $stmt->bind_param('s', $regno);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        
        if($count > 0) {
            echo "<span style='color:red'>Registration Number already has a room assigned!</span>";
        } else {
            echo "<span style='color:green'>Registration Number available for booking.</span>";
        }
    }

    if(!empty($_POST["oldpassword"])) {
    $pass=$_POST["oldpassword"];
    $result ="SELECT password FROM userregistration WHERE password=?";
    $stmt = $mysqli->prepare($result);
    $stmt->bind_param('s',$pass);
    $stmt->execute();
    $stmt -> bind_result($result);
    $stmt -> fetch();
    $opass=$result;
    if($opass==$pass) 
    echo "<span style='color:green'> Password  matched.</span>";
    else echo "<span style='color:red'>Password doesnot match!</span>";
    }


    if(!empty($_POST["roomno"])) {
    $roomno=$_POST["roomno"];
    $result ="SELECT count(*) FROM registration WHERE roomno=?";
    $stmt = $mysqli->prepare($result);
    $stmt->bind_param('i',$roomno);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    if($count>0)
    echo "<span style='color:red'>$count. Seats already full.</span>";
    else
        echo "<span style='color:red'>All Seats are Available</span>";
    }
?>