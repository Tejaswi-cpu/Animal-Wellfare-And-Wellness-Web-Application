<!DOCTYPE html>
<html>
<head>
	<title>Adoption Form</title>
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
    <title>Adoption Form</title>
	
</head>
<body style="background-image: url('images/bask8.jpg');">
	<section class="my-5">
          <div class="py-4">
          <div class="card m-auto" style="width:300px">
          <div class="card-body bg-dark">
               <h2 class="text-center text-white"><b> Adoption Form </b></h2>
          </div>
           </div>
          </div>
          <div class="w-50 m-auto">
                <div class="card m-auto" style="width:800px">
                <div class="card-body bg-dark text-white">
               <form action="adoptinfo.php" method="post"  enctype="multipart/form-data">
                    <div class="form-group">
                         <label>Name</label>
                         <input type="text" id="name" name="name_adopt" autocomplete="off" class="form-control">
                    </div>
                    <div class="form-group">
                         <label>Contact</label>
                         <input type="text" id="contact_adopt"name="contact_adopt" autocomplete="off" class="form-control">
                    </div>
                    <div class="form-group">
                         <label>Address</label>
                         <input type="text" name="address_adopt" autocomplete="off" class="form-control">
                    </div>
               
                <div class="py-3">
               <input type='text' name='pet_id' value='<?php echo $_GET['id'] ?>' hidden>
				</div>
				<div class="my-3"><p>Upload Id Proof :-</p></div>
				<div class="input-group">
				    <button class="btn btn-secondary" type="button" id="inputGroupFileAddon03">Upload</button>
  				    <input type="file" class="form-control" id="inputGroupFile03"  name="idproof_adopt">
				</div>
               
                    <div class="form-group my-1 py-4">
                         <label>Reason of Pet Adoption</label>
                         <textarea class="form-control" name="reason_adopt"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
               </form>
          </div>
     </div>
          </div>
     </section>
</body>
</html>