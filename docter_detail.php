<?php 
	$con = mysqli_connect('localhost', 'root', '', 'animal_welfare');

	$name_doctor = $_POST['name_doctor'];
	$contact_doctor = $_POST['contact_doctor'];
	$contact_email=$_POST['contact_email'];
	$address_doctor = $_POST['address_doctor'];
	$area_doctor = $_POST['area_doctor'];
	$experience_doctor = $_POST['experience_doctor'];
	$qualification_doctor = $_POST['qualification_doctor'];
	$reason_doctor = $_POST['reason_doctor'];
	$sql="select * from doctors";
	$idproof='';
	$result=mysqli_query($con,$sql);
	if(mysqli_num_rows($result)>0){
		while($row=mysqli_fetch_assoc($result)){
			$id=$row['id']+1;
			$idproof=$id.'.png';
		}
	}
	else{
		$sql="ALTER TABLE doctors AUTO_INCREMENT = 1";
		mysqli_query($con,$sql);
		$idproof='1.png';
	}
	$id_tmp=$_FILES['idproof_doctor']['tmp_name'];
	move_uploaded_file($id_tmp,"../Animal Welfare And Wellness Final/Doctor_Proofs/".$idproof);

	$sql = "INSERT INTO doctors VALUES ('','$name_doctor','$contact_doctor','$contact_email','$address_doctor','$area_doctor','$experience_doctor','$qualification_doctor','$idproof','$reason_doctor','NOT APPROVED')";
	

	$rst = mysqli_query($con,$sql);
	mysqli_error($con);

	if($rst)
	{
		echo "<script>if(alert('Doctor Details Inserted Successfully')){window.location.href='index.php'} else{window.location.href='pet_veterinary.php'}</script>";
	}
?>