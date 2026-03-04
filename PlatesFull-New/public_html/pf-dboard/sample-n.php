<?php
include('include-config.php'); 
	
		$pincodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$pincodeID' AND postalcodeFlag=1");
		$pincodeRow = mysqli_fetch_array($pincodeSql); 
		$pincodeName = $pincodeRow['postalcodeName'];

		$cheftypeSql  = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeID='$cheftypeID' AND cheftypeFlag=1");
		$cheftypeRow  = mysqli_fetch_array($cheftypeSql); 
		$cheftypeName = $cheftypeRow['cheftypeName'];

		$nationalitySql  = $mysqli->query("SELECT * FROM sm_nationality WHERE nationalityID='$nationalityID' AND nationalityFlag=1");
		$nationalityRow  = mysqli_fetch_array($nationalitySql); 
		$nationalityName = $nationalityRow['nationalityName'];

		$languagesspokenSql  = $mysqli->query("SELECT * FROM sm_languages_spoken WHERE languagesspokenID='$languagesspokenID' AND languagesspokenFlag=1");
		$languagesspokenRow  = mysqli_fetch_array($languagesspokenSql); 
		$languagesspokenName = $languagesspokenRow['languagesspokenName'];

		$cheftypeSql  = $mysqli->query("SELECT * FROM sm_chef_type WHERE cheftypeID='$cheftypeID' AND cheftypeFlag=1");
		$cheftypeRow  = mysqli_fetch_array($cheftypeSql); 
		$cheftypeName = $cheftypeRow['cheftypeName'];

		$areasofexpertiseSql  = $mysqli->query("SELECT * FROM sm_areas_of_expertise WHERE areasofexpertiseID='$areasofexpertiseID' AND areasofexpertiseFlag=1");
		$areasofexpertiseRow  = mysqli_fetch_array($areasofexpertiseSql); 
		$areasofexpertiseName = $areasofexpertiseRow['areasofexpertiseName'];

		$preferreddaysSql  = $mysqli->query("SELECT * FROM sm_preferred_days WHERE preferreddaysID='$preferreddaysID' AND preferreddaysFlag=1");
		$preferreddaysRow  = mysqli_fetch_array($preferreddaysSql); 
		$preferreddaysName = $preferreddaysRow['preferreddaysName'];

		$preferredtimeofworkSql  = $mysqli->query("SELECT * FROM sm_preferred_time_of_work WHERE preferredtimeofworkID='$preferredtimeofworkID' AND preferredtimeofworkFlag=1");
		$preferredtimeofworkRow  = mysqli_fetch_array($preferredtimeofworkSql); 
		$preferredtimeofworkName = $preferredtimeofworkRow['preferredtimeofworkName'];

		$dishesSql  = $mysqli->query("SELECT * FROM sm_dishes WHERE dishesID='$dishesID' AND dishesFlag=1");
		$dishesRow  = mysqli_fetch_array($dishesSql); 
		$dishesName = $dishesRow['dishesName'];
		


		// $smSql  = $mysqli->query("SELECT * FROM support_modules WHERE smFlag=1");
		// while($smRow  = mysqli_fetch_array($smSql)) {
		// $smFileName = $smRow['smPage'];
	    // $myfile = fopen($smFileName, "w");
	    // copy('sm-areas-of-expertise.php', $smFileName); 
	    // unlink($smFileName); //for delete files
		//}


		

?>