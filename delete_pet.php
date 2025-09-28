<?php 
	$con = mysqli_connect('localhost', 'root', '', 'animal_welfare');
    $sql="DELETE FROM pets WHERE id='".$_GET['id']."'";
    $rst=mysqli_query($con,$sql);
    $sql="select * from pets";
	$id='';
	$result=mysqli_query($con,$sql);
	if(mysqli_num_rows($result)>0){
		while($row=mysqli_fetch_assoc($result)){
			$id=$row['id']+1;
		}
	}
	else{
		$id='1';
	}
    $sql="ALTER TABLE pets AUTO_INCREMENT = $id";
	mysqli_query($con,$sql);
    $name='../Animal Welfare And Wellness Final/Pet_Images/'.$id.'.png';
	unlink($name);
	if($rst)
	{
		echo "<script>if(alert('Deleted Successfully')){window.location.href='pets.php'} else{window.location.href='pets.php'}</script>";
	}
?>