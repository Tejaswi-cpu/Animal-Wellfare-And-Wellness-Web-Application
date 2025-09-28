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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Register Doctors</title>
</head>
<body>
    <body style="background-image: url('images/backgrounds/bg1 (17).jpg');">
    <section class="my-5">
          <div class="py-4">
             <div class="card m-auto" style="width:400px">
               <h2 class="text-center"><b> Doctor Registration </b></h2>
           </div>
       </div>
          </div>
          <div class="w-50 m-auto">
          <div class="card m-auto" style="width:800px">
            <img src="images/back9.jpg" class="img-fluid aboutimg" style="height: 850px;width: 900px;">
                <div class="card-img-overlay">
          <div class="card-body">
               <form action="docter_detail.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                         <label>Full Name</label>
                         <input type="text" name="name_doctor" autocomplete="off" class="form-control" placeholder="Enter Your Full Name" required>
                    </div>
              
                
                    <div class="form-group">
                         <label>Contact No</label>
                         <input type="text" name="contact_doctor" autocomplete="off" class="form-control" placeholder="Enter Your Correct Mobile Number" pattern="[789][0-9]{9}" maxlength="10" required>
                    </div>
                    <div class="form-group">
                         <label>Contact Email</label>
                         <input type="email" name="contact_email" autocomplete="off" class="form-control" placeholder="Enter Your Correct Email" required>
                    </div>
                
                
                    <div class="form-group">
                         <label>Clinic Address</label>
                         <input type="text" name="address_doctor" autocomplete="off" class="form-control" placeholder="Enter Correct Clinic Address" required>
                    </div>
                    <div class="form-group">
                         <label>Area Possible to Visit</label>
                         <input type="text" name="area_doctor" autocomplete="off" class="form-control" placeholder="Enter Possible Area can Visit You" required >
                    </div>
                    <div class="form-group">
                         <label>Experience</label>
                         <input type="text" name="experience_doctor" autocomplete="off" class="form-control" placeholder="Enter Experience" required>
                    </div>
                    <div class="form-group">
                         <label>Qualification</label>
                         <input type="text" name="qualification_doctor" autocomplete="off" class="form-control" placeholder="Enter Your Correct Qualification" required>
                    </diV>  
                <div class="my-3"><p>Upload Id Proof(Certificate of Doctor) :-</p></div>
                <div class="input-group">
                    <button class="btn btn-secondary" type="button" id="inputGroupFileAddon03">Upload</button>
                    <input type="file" class="form-control" id="inputGroupFile03"  name="idproof_doctor" required>
                </div>
                    <div class="form-group my-1 py-4">
                         <label>Reason for being Volenteer</label>
                         <textarea class="form-control" name="reason_doctor" placeholder="Enter Reason FOr You Have Been Volenteer"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
               </form>
           </div>
       </div>
          </div>
     </section>
</body>
</html>
</body>
</html>