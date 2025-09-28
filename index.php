<!DOCTYPE html>
<?php
if(isset($_POST['rescue'])){
  $conn=mysqli_connect("localhost","root","","animal_welfare");
  $sql="insert into complains values('','".$_POST['name']."','".$_POST['email']."','".$_POST['subject']."','".$_POST['phone']."','".$_POST['messege']."')";
  mysqli_query($conn,$sql);
  echo "<script>if(alert('Complain posted')){window.location.href='index.php'} else{window.location.href='index.php'}</script>";
	
}
?>
<html lang="en">
<head>
    <title>Animal Welfare And Wellness</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;1,400&family=Chivo+Mono:wght@100;400&family=DynaPuff&family=Handlee&family=Josefin+Sans:ital@1&family=Shantell+Sans:wght@300&family=Vollkorn&display=swap" rel="stylesheet">

</head>
<body style=" background-image:url('images/backgrounds/bg1 (8).jpg');">
  <!-- NAVBAR SECTION-->
    <nav class="navbar navbar-expand-lg navbar-light bg-dark"style="background-image:url('images/backgrounds/bg1 (8).jpg')">
        <a class="navbar-brand" href="index.php"><h4><b>Animal Welfare & Wellness</b></h4></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item active">
        <a class="nav-link" href="index.php"><b>Home </b><span class="sr-only">(current)</span></a>
      </li>
          <li class="nav-item">
               <a class="nav-link" href="#about"><b>About</b></a>
          </li>
          <li class="nav-item">
               <a class="nav-link" href="#complain"><b>Complain</b></a>
          </li>
           <li class="nav-item">
               <a class="nav-link" href="#contact"><b>Contact</b></a>
          </li>
               <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#services" id="navbardrop" data-toggle="dropdown">
                  <b>Services</b>
                </a>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="doctor_registration.php">Doctor Registration</a>
                  <hr class="dropdown-divider">
                  <a class="dropdown-item" href="pet_veterinary.php">Pet Veterinary</a>
                  <hr class="dropdown-divider">
                  <a class="dropdown-item" href="food_and_nutrition.php">Food & Nutrition</a>
                </div>
           
         </li>
          <!--li class="nav-item">
                <a class="nav-link" href="services.php">Adopt Pet</a>
          <li class="nav-item"-->
         
        <div class="dropdown mr-2">
         <button class="btn btn-secondary dropdown-toggle" type="button" id="adopt_pet" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Adopt Pet
        </button>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
          <li><a class="dropdown-item" href="dogs.php">Dogs</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="cat.php">Cats</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="birds.php">Birds</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="other.php">Other</a></li>
          </ul>
  </div>
          <li class="nav-item">
               <a class="btn btn-primary" type="button" href="adminlogin.php"> Admin Login </a>
          </li>
  </nav>

 <!--Slider-->
 <section class="my-1">
          <div class="col-lg-12 col-md-08 col-08">
            <div class="card m-auto" style="width:1400px">
            <div class="card-body bg-secondary">
                <div id="demo" class="carousel slide" data-ride="carousel">
                <ul class="carousel-indicators">
                  <li data-target="#demo" data-slide-to="0" class="active"></li>
                  <li data-target="#demo" data-slide-to="1"></li>
                  <li data-target="#demo" data-slide-to="2"></li>
                </ul>
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img class="d-block w-80"src="images/slider/slider1.jpg" alt="slider_one" width="1100" height="500">
                    <div class="carousel-caption">
                      <h3></h3>
                      <p></p>
                    </div>   
                  </div>
                  <div class="carousel-item">
                    <img src="images/slider/slider3.jpeg" alt="slider_two" width="1100" height="500">
                    <div class="carousel-caption">
                      <h3></h3>
                      <p></p>
                    </div>   
                  </div>
                  <div class="carousel-item">
                    <img src="images/slider/slider5.jpeg" alt="slider_three" width="1100" height="500">
                    <div class="carousel-caption">
                      <h3></h3>
                      <p></p>
                    </div>   
                  </div>
                </div>
                <a class="carousel-control-prev" href="#demo" data-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </a>
                <a class="carousel-control-next" href="#demo" data-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </a>
            </div>
            </div>
        </div>
        </div>
  </section>
  <section class="my-4" id="about">
     <div class="py-5">
        <div class="card m-auto" style="width:250px">
            <div class="card-body bg-secondary"-->
      <h2 class="text-center"><b>About Us</b></h2> 
     </div>
    </div>
      </div>
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-6 col-md-6 col-12">
        <div class="card">
            <div class="card-body bg-secondary text-white">
          <img src="images/about1.jpg" class="img-fluid aboutimg">
        </div>
        </div>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <div class="card">
                <img src="images/back9.jpg" class="img-fluid aboutimg" style="height: 500px;width: 750px;">
                <div class="card-img-overlay">
          <h4 class="display-6 "><b>"The greatness of a nation and its moral progress can be judged by the way its animals are treated."</b></h4>
          <p><b>-Mahatma Gandhi</b></p>
          <p>1) Welcome to our animal welfare and wellness web application! Our mission is to provide a platform where animal lovers can come together to learn about animal welfare and wellness, share knowledge and experiences.</p>

           <p>2) Our team is dedicated to promoting the humane treatment of animals and educating the public on the importance of animal welfare. We provide resources and information on animal care, health, and behavior, as well as tips and advice on how to support animal rescue and adoption efforts.</p>

          <p>3) We believe that by working together and sharing our knowledge and resources, we can make a positive impact on the lives of animals everywhere. Join us in our mission to promote animal welfare and wellness and help make the world a better place for all creatures great and small.</p>
           <a href="adoptform.php" class="btn btn-primary"> Adopt a Pet </a>
        </div>
    
    </div>
        </div>  
        </div>
        </div>
      </div>
   </section>
<!--Services-->
   <section class="my-4">
          <div class="py-5">
            <div class="card m-auto" style="width:250px">
                <div class="card-body bg-secondary">
               <h2 class="text-center"><b> Services </b></h2>
          </div> 
      </div>
      </div>
               <div class="container-fluid">
               <div class="row">
                    <div class="col-lg-4 col-md-4 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/service1.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title">Doctor Registration</h4>
                             <p class="card-text"></p>
                             <a href="doctor_registration.php" class="btn btn-primary"> Register </a>
                            </div>
                         </div> 
                    </div>
                     <div class="col-lg-4 col-md-4 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/service2.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title">Pet Veterinary</h4>
                             <p class="card-text"></p>
                             <a href="pet_veterinary.php" class="btn btn-primary"> Get Help </a>
                            </div>
                         </div> 
                    </div>    
                     <div class="col-lg-4 col-md-4 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/service3.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title">Food & Nutrition</h4>
                             <p class="card-text"></p>
                             <a href="food_and_nutrition.php" class="btn btn-primary"> Info </a>
                            </div>
                         </div> 
                    </div>        
               </div>   
          </div> 
     </section>
<!--adopt pet-->
     <section class="my-5">
          <div class="py-5">
            <div class="card m-auto" style="width:250px">
                <div class="card-body bg-secondary ">
               <h2 class="text-center"><b> Adopt Pet </b></h2>
           </div>
          </div> 
      </div>
               <div class="container-fluid">
               <div class="row">
                    <div class="col-lg-3 col-md-3 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/pet1.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title"> Dogs </h4>
                             <p class="card-text"></p>
                             <a href="dogs.php" class="btn btn-primary"> See More </a>
                            </div>
                         </div> 
                    </div>
                     <div class="col-lg-3 col-md-3 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/pet2.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title"> Cats </h4>
                             <p class="card-text"></p>
                             <a href="cat.php" class="btn btn-primary"> See More </a>
                            </div>
                         </div> 
                    </div>    
                     <div class="col-lg-3 col-md-3 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/pet3.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title"> Birds </h4>
                             <p class="card-text"></p>
                             <a href="birds.php" class="btn btn-primary"> See More </a>
                            </div>
                         </div> 
                    </div>        
                    <div class="col-lg-3 col-md-3 col-12">
                         <div class="card">
                         <img class="card-img-top" src="images/pet4.jpg" alt="Card image">
                            <div class="card-body bg-secondary">
                             <h4 class="card-title"> Other </h4>
                             <p class="card-text"></p>
                             <a href="other.php" class="btn btn-primary"> See More </a>
                            </div>
                         </div> 
                    </div>        
               </div>   
          </div> 
     </section>


     <section class="my-5" id="complain">
          <div class="py-4">
            <div class="card m-auto" style="width:250px">
                <div class="card-body bg-secondary">
               <h4 class="text-center"><b> Animal Rescue Complain</b></h2>
          </div>
      </div>
  </div>
          <div class="w-50 m-auto py-3">
            <div class="card m-auto" style="width:800px">
                <img src="images/backgrounds/bg1 (6).jpg" class="img-fluid aboutimg" style="height: 550px;width: 900px;">
                <div class="card-img-overlay">
               <form action="" method="post">
                    <div class="form-group">
                         <label>Name</label>
                         <input type="text" id="name" name="name" autocomplete="off" class="form-control" placeholder="Enter Your Full Name" required>
                    </div>
        
                    <div class="form-group">
                         <label>Email Id</label>
                         <input type="text" id="email" name="email" autocomplete="off" class="form-control" placeholder="Enter Your Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" required>
                    </div>
               
                    <div class="form-group">
                         <label>Subject</label>
                         <input type="text" id="subject" name="subject" autocomplete="off" class="form-control" placeholder="Enter The Subject" required>
                    </div>
 
                    <div class="form-group">
                         <label>Phone No</label>
                         <input type="text" id="phone" name="phone" autocomplete="off" class="form-control"
                         placeholder="Enter Ten Digit Mobile Number" pattern="[789][0-9]{9}"
                         maxlength="10" required>
                    </div>
                    <div class="form-group">
                         <label>Your Messege</label>
                         <input class="form-control" maxlength="500" id="messege" name="messege" placeholder="Enter Your Message For You Contacting Us...">
                    </div>

                    <button type="submit" class="btn btn-success my-3" name='rescue'>Submit</button>
               </form>
          </div>
      </div>
     </section>
    <section id="contact">
    <div class="py-4" >
            <div class="card m-auto" style="width:250px">
                <div class="card-body bg-secondary">
               <h2 class="text-center"><b>Contact Us</b></h2>
          </div>
      </div>
  </div>
     <footer>
        <div class="card m-auto" style="width:1400px;background-image: url('images/backgrounds/bg1 (8).jpg');">
          <p class="p-1 text-white">
          <div class="text-center"> 
               <h4><b>Call: +917448049638 | Email: animalwelfarewellness@gmail.com | Visit Office: Government Polytechnic, Ahmednagar</b></h4>  
          </div>
          </p>
      </div>
  </div>
     </footer>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>