<!DOCTYPE html>
<html>
<head>
  <title> Others </title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;1,400&family=Chivo+Mono:wght@100;400&family=DynaPuff&family=Handlee&family=Josefin+Sans:ital@1&family=Shantell+Sans:wght@300&family=Vollkorn&display=swap" rel="stylesheet">
</head>
<body style="background-image: url('images/bask8.jpg');">
      <section class="my-5">
          <div class="py-5">
            <div class="card m-auto"style="width:200px;">
                <div class="card-body bg-dark">
               <h2 class="text-center text-white"><b> Others </b></h2>
           </div>
       </div>
          </div> 
               <div class="container-fluid">
               <div class="row">
               <?php
                     $conn=mysqli_connect("localhost","root","","animal_welfare");
                     $sql="SELECT * FROM pets where Pet_Category='Other'";
                     $result=mysqli_query($conn,$sql);
                     if(mysqli_num_rows($result)>0){
                         while($row=mysqli_fetch_assoc($result)){
                    ?>
                    <div class="col-lg-3 col-md-3 col-12">
                         <div class="card">
                         <img class="card-img-top" src="../Animal Welfare And Wellness Final/Pet_Images/<?php echo $row['Pet_Image']; ?>" height='200' width='200' alt="Card image">
                            <div class="card-body bg-dark text-white">
                             <h4 class="card-title"> <?php echo $row['Pet_Name'] ?> </h4>
                             <p class="card-text"></p>
                             <p class="card-text">Age:<?php echo $row['Pet_Age'] ?></p>
                             <a href="adoptform.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"> Adopt Me </a>
                            </div>
                         </div> 
                    </div>
                    <?php
                         }
                    }
                    ?>
                    </div>        
               </div>
               
     </section>
</body>
</html>