<?php
session_start();
if(isset($_SESSION['adminemail'])){
    session_destroy();
    echo "<script>if(alert('Logged Out')){window.location.href='index.php'} else{window.location.href='index.php'}</script>";
	
}
?>