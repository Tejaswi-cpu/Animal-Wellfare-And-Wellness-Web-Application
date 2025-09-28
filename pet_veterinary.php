<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,300;1,400&family=Chivo+Mono:wght@100;400&family=DynaPuff&family=Handlee&family=Josefin+Sans:ital@1&family=Shantell+Sans:wght@300&family=Vollkorn&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title>Pet Veterinary</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url('images/bask8.jpg')">
    <section class="my-3">
          <div class="py-3">
            <div class="card m-auto" style="width:300px">
                <div class="card-body bg-dark text-white">
               <h2 class="text-center"><b>Pet Veterinary</b></h2>
          </div> </div>
      </div>
                <?php
                        $con = mysqli_connect('localhost','root','','animal_welfare');
                        $sql = "select * from doctors";
                        $result = mysqli_query($con,$sql);
                ?>
               <div class="container-fluid">
               <div class="row">
                <?php
                        if(mysqli_num_rows($result)>0)
                        {
                            while($row = mysqli_fetch_assoc($result))
                            {

                ?>

                    <div class="col-lg-4 col-md-4 col-12 my-5">
                         <div class="card m-auto" style="width: 450px;">
                            <div class="card-body bg-dark text-white">
                             <h4 class="card-title"><b><?php echo $row['name']?></b></h4>
                             <hr>
                             <p class="card-text"><?php echo $row['qualification']?></p>
                             <hr>
                             <p class="card-text"><?php echo $row['experience']?></p>
                             <hr>
                             <p class="card-text"><?php echo $row['address']?></p>
                             <hr>
                             <p class="card-text"><?php echo $row['area']?></p>
                             <hr>
                             <p class="card-text"><?php echo $row['mobile']?></p>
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
               </div>   
          </div> 
     </section>
</body>
</html>