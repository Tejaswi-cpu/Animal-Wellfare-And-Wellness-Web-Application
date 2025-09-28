<?php  

$con = mysqli_connect('localhost', 'root', '', 'animal_welfare');
$name_adopt = $_POST['name_adopt'];
$contact_adopt = $_POST['contact_adopt'];
$address_adopt = $_POST['address_adopt'];
$pet_id= $_POST['pet_id'];
$reason_adopt = $_POST['reason_adopt'];

$sql="select * from adopted";
	$idproof='';
	$result=mysqli_query($con,$sql);
	if(mysqli_num_rows($result)>0){
		while($row=mysqli_fetch_assoc($result)){
			$id=$row['id']+1;
			$idproof=$id.'.png';
		}
	}
	else{
		$sql="ALTER TABLE adopted AUTO_INCREMENT = 1";
		mysqli_query($con,$sql);
		$idproof='1.png';
	}
	$id_tmp=$_FILES['idproof_adopt']['tmp_name'];
	move_uploaded_file($id_tmp,"../Animal Welfare And Wellness Final/Adopter_Proof/".$idproof);
$query = "INSERT INTO adopted VALUES ('','$pet_id','$name_adopt','$contact_adopt','$address_adopt','$idproof','$reason_adopt')";

$rst = mysqli_query($con,$query);
	mysqli_error($con);

	if($rst)
	{
		echo "<script>if(alert('Adopt Details Inserted Successfully')){window.location.href='index.php'} else{window.location.href='index.php'}</script>";
	}
?>