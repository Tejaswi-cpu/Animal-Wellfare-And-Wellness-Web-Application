<?php 
	$con = mysqli_connect('localhost', 'root', '', 'animal_welfare');
    $sql="UPDATE doctors set status='APPROVED' WHERE id='".$_GET['id']."'";
    $rst=mysqli_query($con,$sql);
	if($rst)
	{
		echo "<script>if(alert('Approved Successfully')){window.location.href='doctors.php'} else{window.location.href='doctors.php'}</script>";
	}
?>