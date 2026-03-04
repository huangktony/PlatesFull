<?php
include('include-config.php');  

if(isset($_GET['chefid']) && ($_GET['chefid'] > 0)) { 
	$chefid           = $_GET['chefid'];

	$chefSql          = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefid");
	$chefRow          = mysqli_fetch_array($chefSql);
	$chefUniqueID     = $chefRow['chefUniqueID'];
	$chefFirstName    = $chefRow['chefFirstName'];
	$chefFirstNameUrl = str_replace(' ', '-', strtolower($chefFirstName));

	echo '<a class="text-warning" style="font-size: small;" href="'.$pgl_chef_profile.'/'.$chefFirstNameUrl.'/'.$chefUniqueID.'" target="_blank">View Chef Profile</a>';

}
?>