<!DOCTYPE html>
<?php 

if(isset($_POST['submit'])){
$conn=mysqli_connect('localhost', 'root', '', 'animal_welfare');
$sql="select * from admin where email='".$_POST['email']."' and password='".$_POST['password']."'";
$result=mysqli_query($conn,$sql);
$r=mysqli_num_rows($result);
if($r>0){
  session_start();
  $_SESSION['adminemail']=$_POST['email'];
  $_SESSION['adminpass']=$_POST['password'];
  echo "<script>if(alert('Admin Login Successfully')){window.location.href='adminindex.php'} else{window.location.href='adminindex.php'}</script>";
}else{
echo "<script>if(alert('Admin Login Failed')){window.location.href='adminlogin.php'} else{window.location.href='adminlogin.php'}</script>";
}
}

?>
<html>
<head>
  <title>Admin Login </title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;1,400&family=Chivo+Mono:wght@100;400&family=DynaPuff&family=Handlee&family=Josefin+Sans:ital@1&family=Shantell+Sans:wght@300&family=Vollkorn&display=swap" rel="stylesheet">
</head>
<body>
 <section class="vh-100" style="background-image: url('images/backgrounds/bg1 (15).jpg');">
  <div class="container py-3 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col col-xl-10">
        <div class="card" style="border-radius: 1rem;">
          <div class="row g-0">
            <div class="col-md-6 col-lg-6 d-none d-md-block">
              <img src="images/back10.jpg"
                alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
            </div>
            <div class="col-md-6 col-lg-6 d-flex align-items-center">
              <div class="card-body p-4 p-lg-5 text-black">

                <form method="post">
                    <h4 class="text-center"><ul>Animal Welfare & Wellness</ul></h4>
                    <h2 class="text-center"><b>Admin Login</b></h2>
                  <div class="d-flex align-items-center mb-3 pb-1">
                    
                  </div>
                  <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example17">Email address</label>
                    <input type="email" id="emmail1" name="email" class="form-control form-control-lg" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" placeholder="Enter Correct Email Address" required />
                  </div>

                  <div class="form-outline mb-4">
                    <label class="form-label" for="form2Example27">Password</label>
                    <input type="password" id="password1" name="password" class="form-control form-control-lg" placeholder="Enter Correct Password" required />
                  </div>

                  <div class="pt-1 mb-4">
                    <button class="btn btn-dark btn-lg btn-block" name="submit" type="submit">Login</button>
                  </div>
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>