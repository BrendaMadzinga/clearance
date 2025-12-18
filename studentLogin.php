<?php 
include("connect.php");
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZOU | LOGIN</title>
    <!-- Core CSS - Include with every page -->
    <link href="assets/plugins/bootstrap/bootstrap.css" rel="stylesheet" />
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/plugins/pace/pace-theme-big-counter.css" rel="stylesheet" />
   <link href="assets/css/style.css" rel="stylesheet" />
      <link href="assets/css/main-style.css" rel="stylesheet" />
      <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">

</head>

<body class="body-Login-back">

    <div class="container">
       
        <div class="row">
            
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default"> 
                                              
                    <div class="panel-heading">
                        <center> <div class=" ">
               <img src="assets/img/logo.png" width="220" height="65">
                </div>   </center>   
                        
                        <br>
                        <center><h2 class="panel-title">Login to ZOU Clearance</h2></center>
                        <center><h3 class="panel-title">Management System</h3></center>
                        <br>
                    </div>
                    <div class="panel-body">
                        <form role="form" method="post" action="">
                            <fieldset>
                                <div class="form-group mb-5">
                                    <input class="form-control" placeholder="Student ID No." type="text" autofocus name="reg_number">
                                </div>
                                <br>
                                <div class="form-group">
                                    <input class="form-control" placeholder="Password" type="password" value="" name="pass">
                                </div>
                                <br>
                                <button class="btn btn-lg btn-success btn-block" name="submita">Login</button>
                                <br>
                                <center><p>Dont have an account? Register <a href="studentRegister.php">Here</a></p></center>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

     <!-- Core Scripts - Include with every page -->
    <script src="assets/plugins/jquery-1.10.2.js"></script>
    <script src="assets/plugins/bootstrap/bootstrap.min.js"></script>
    <script src="assets/plugins/metisMenu/jquery.metisMenu.js"></script>

</body>

</html>
<?php 
global $con;
session_start();
   if(isset($_POST['submita'])){
        $reg=mysqli_real_escape_string($con,$_POST['reg_number']);
        $password=mysqli_real_escape_string($con,$_POST['pass']);
        
        $usercount=0;
        $checkuser="select * from students where regNumber='$reg'";
        $execute=mysqli_query($con,$checkuser);
        $usercount=mysqli_num_rows($execute);
        if($usercount>0){
            while($row_pass=mysqli_fetch_array($execute)){
                $number=$row_pass['regNumber'];
                $name=$row_pass['firstName'];
                $hashpass=$row_pass['password'];
                $hash=password_verify($password,$hashpass);

                if($hash==0){
                    echo '<script>alert("Incorrect Reg. Number or Password!"); window.location="studentLogin.php"</script>';
                }else{
                    session_start();
                    $_SESSION['student_id'] = $row_pass['regNumber'];
                    echo '<script>alert("Welcome Onboard '.$name.' .You can now start the clearance process."); window.location="index.php?id=studentHome"</script>';
                }
            }
        }else{
            echo '<script>alert("Incorrect Reg. Number or Password!"); window.location="studentLogin.php"</script>';
        }
    
}
?>
