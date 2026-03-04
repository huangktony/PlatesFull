<?php
	
	$startsAtDish = 0.00; $startsAt = 0.00;
	
	$pmSql = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID='$partymenuUniqueIDStartsAt'");
	$pmRow = mysqli_fetch_array($pmSql);
	$partymenuPerPersonCharge   = trim($pmRow['partymenuPerPersonCharge']);
	$partymenuPerPersonStarting = trim($pmRow['partymenuPerPersonStarting']);
	

	$pmcSql = $mysqli->query("SELECT * FROM party_menu_course WHERE partymenuUniqueID='$partymenuUniqueIDStartsAt' AND pmcourseType='Mandatory' AND pmcourseActiveStatus='Active' AND pmcourseFlag=1");
	while ($pmcRow = mysqli_fetch_assoc($pmcSql)) {
		$pmcourseID          = $pmcRow['pmcourseID'];
		$pmcourseMaxDishPick =  (int) trim($pmcRow['pmcourseMaxDishPick']);
		
		$pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE partymenuUniqueID='$partymenuUniqueIDStartsAt' AND pmcourseID='$pmcourseID' AND pmdishFlag=1 AND pmdishActiveStatus='Active' ORDER BY pmdishCost ASC LIMIT $pmcourseMaxDishPick");
        while ($pmdRow = mysqli_fetch_assoc($pmdSql)) {
			 $startsAtDish += $pmdRow['pmdishCost'];
		}
	}

	$startsAt = $partymenuPerPersonCharge+$startsAtDish;
	$updateStartsAt = $mysqli->query("UPDATE party_menu SET partymenuPerPersonStarting='$startsAt' WHERE partymenuUniqueID='$partymenuUniqueIDStartsAt'");

?>