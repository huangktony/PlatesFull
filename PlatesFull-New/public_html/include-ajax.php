<?php
// include('include-config.php');  

session_start();  

$mysqli = new mysqli('localhost', 'uat2platesful_dbun_u2pf_user', 'A$5nu$+WgPRZfrSRLn', 'uat2platesful_dbn_uat2_website');
if ($mysqli->connect_error) {
    die('Error : (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
} 

if(isset($_GET['chefuid']) && isset($_GET['date']) && isset($_GET['slot'])) {
	$chefuid       = $_GET['chefuid'];
	$selecteddate  = $_GET['date'];

	if($selecteddate == '') {
    	unset($_SESSION['slots']);
        return false; exit;
    }

	$selecteddate1 = strtotime($selecteddate);
	$selectedDay   = date('l', $selecteddate1);

	$fieldName = 'availability'.$selectedDay;

	$chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefuid' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");

    $chefCount = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
    	unset($_SESSION['slots']);
        return false; exit;
    }
    if($chefCount == 1) {
		$chefRow        = mysqli_fetch_array($chefSql);
		$chefID         = $chefRow['chefID'];
		$chefSlotSql    = $mysqli->query("SELECT * FROM chef_availability WHERE chefID='$chefID' AND availabilityFlag=1");
		$chefSlotRow    = mysqli_fetch_array($chefSlotSql);
		$availableSlots = $chefSlotRow[$fieldName];
		$_SESSION['slots']['chefID']       = $chefID;
		$_SESSION['slots']['chefUID']      = $chefuid;
		$_SESSION['slots']['selecteddate'] = $selecteddate;
		$_SESSION['slots']['selectedDay']  = $selectedDay;
		$_SESSION['slots']['availability'] = $availableSlots;
		 return true; exit;
    }
}
if(isset($_GET['chefuid']) && isset($_GET['date']) && isset($_GET['slot1'])) {
	$chefuid       = $_GET['chefuid'];
	$selecteddate  = $_GET['date'];

	if($selecteddate == '') {
    	unset($_SESSION['slots1']);
        return false; exit;
    }

	$selecteddate1 = strtotime($selecteddate);
	$selectedDay   = date('l', $selecteddate1);

	$fieldName = 'availability'.$selectedDay;

	$chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefuid' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");

    $chefCount = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
    	unset($_SESSION['slots1']);
        return false; exit;
    }
    if($chefCount == 1) {
		$chefRow        = mysqli_fetch_array($chefSql);
		$chefID         = $chefRow['chefID'];
		$chefSlotSql    = $mysqli->query("SELECT * FROM chef_availability WHERE chefID='$chefID' AND availabilityFlag=1");
		$chefSlotRow    = mysqli_fetch_array($chefSlotSql);
		$availableSlots = $chefSlotRow[$fieldName];
		$_SESSION['slots1']['chefID']       = $chefID;
		$_SESSION['slots1']['chefUID']      = $chefuid;
		$_SESSION['slots1']['selecteddate'] = $selecteddate;
		$_SESSION['slots1']['selectedDay']  = $selectedDay;
		$_SESSION['slots1']['availability'] = $availableSlots;
		 return true; exit;
    }
}


if(isset($_GET['did']) && isset($_GET['qty']) && isset($_GET['new'])) { 
	$dishid   = $_GET['did'];
	$qty      = $_GET['qty'];
	$days     = $_GET['days'];
	$hourcost = $_GET['hcost'];

	$idishSql                  = $mysqli->query("SELECT * FROM individual_dish WHERE idishID='$dishid'");
	$idishRow                  = mysqli_fetch_array($idishSql);
	$chefID                    = $idishRow['chefID'];
	$idishNameVal              = trim($idishRow['idishName']);

	$idishTypeVal              = trim($idishRow['idishType']);
	$idishServingDetailsVal    = trim($idishRow['idishServingDetails']);
	$idishPriceVal             = trim($idishRow['idishPrice']);
	$idishMinQtyVal            = trim($idishRow['idishMinQty']);
	$idishMaxQtyVal            = trim($idishRow['idishMaxQty']); 

	$idishMenuDetailsVal       = trim($idishRow['idishMenuDetails']);
	$idishImageVal             = trim($idishRow['idishImage']); 
	$idishDishCategoryVal      = trim($idishRow['idishDishCategory']);
	$idishMinimumSpendVal      = trim($idishRow['idishMinimumSpend']);
	$idishCuisineVal           = trim($idishRow['idishCuisine']);
	$idishDurationVal          = trim($idishRow['idishDuration']);
	$idishDietaryAttributesArr = json_decode($idishRow['idishDietaryAttributes'], TRUE);
	$idishBestPracticesArr     = json_decode($idishRow['idishBestPractices'], TRUE);
	$idishActive               = trim($idishRow['idishActive']);

	$dishecategorySql          = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID='$idishDishCategoryVal' AND dishcategoryFlag=1");
	$dishecategoryRow          = mysqli_fetch_array($dishecategorySql); 
	$dishcategoryName          = $dishecategoryRow['dishcategoryName'];

	$dishesSql                 = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$idishCuisineVal' AND cuisinesFlag=1");
	$dishesRow                 = mysqli_fetch_array($dishesSql); 
	$cuisinesName              = $dishesRow['cuisinesName'];

	if(!isset($_SESSION['pf-cart']['setmenu'][$dishid])) { $_SESSION['pf-cart']['setmenu'][$dishid]['idishid'] = $dishid; }

	if(isset($_SESSION['pf-cart']['setmenu'][$dishid]))  { 
		$_SESSION['pf-cart']['setmenu'][$dishid]['idishid']      = $dishid; 
		$_SESSION['pf-cart']['setmenu'][$dishid]['dishname']     = $idishNameVal; 
		$_SESSION['pf-cart']['setmenu'][$dishid]['categoryid']   = $idishDishCategoryVal;
		$_SESSION['pf-cart']['setmenu'][$dishid]['categoryname'] = $dishcategoryName; 
		$_SESSION['pf-cart']['setmenu'][$dishid]['cuisineid']    = $idishCuisineVal;
		$_SESSION['pf-cart']['setmenu'][$dishid]['cuisinename']  = $cuisinesName; 
		$_SESSION['pf-cart']['setmenu'][$dishid]['qty']          = $qty;  
		$_SESSION['pf-cart']['setmenu'][$dishid]['price']        = $idishPriceVal;  
		$_SESSION['pf-cart']['setmenu'][$dishid]['duration']     = $idishDurationVal;
		$_SESSION['pf-cart']['setmenu'][$dishid]['type']         = $idishTypeVal;
		$_SESSION['pf-cart']['setmenu'][$dishid]['minqty']       = $idishMinQtyVal; 
		$_SESSION['pf-cart']['setmenu'][$dishid]['servingupto']  = $idishServingDetailsVal;  
	}

	if(!isset($_SESSION['pf-cart']['setmenu'][$dishid])) { $_SESSION['pf-cart']['setmenu'][$dishid] = $qty; }
	if(count($_SESSION['pf-cart']['setmenu']) == 0) { unset($_SESSION['pf-cart']); }

	if($qty == 0) { unset($_SESSION['pf-cart']['setmenu'][$dishid]); } 

	$totalcostfrom = $totalcostto = 0;

	if(count($_SESSION['pf-cart']['setmenu']) > 0) {

		$totalDuration = 0; $sessServesupto = 0;
		$sessCart = $_SESSION['pf-cart']['setmenu'];

		$qytIncreasepercent = 10;
		$servingsIncreasepercent = 10;
		$totalAmount = 0;

		foreach($sessCart as $sessCartVal) {
			$sessType     = $sessCartVal['type'];
			$sessQty      = $sessCartVal['qty'];
			$sessMinQty   = $sessCartVal['minqty'];
			$sessDuration = $sessCartVal['duration'];
			$sessPrice    = $sessCartVal['price'];

			if($sessType == 'Quantity') {
				if($sessQty > $sessMinQty) { 
					$calcBalQty = $sessQty-$sessMinQty; 
					$calcBalQtyBy2 = ceil($calcBalQty/2);
					$totalDishQtyMins = $sessDuration + ($sessDuration * ($calcBalQtyBy2*$qytIncreasepercent/100));
				}
				if($sessQty == $sessMinQty) {
				 	$totalDishQtyMins = $sessDuration; 
				}
			}

			if($sessType == 'Servings') {

				// if($sessQty > $sessMinQty) { 
				// 	$calcBalQty = $sessQty-$sessMinQty; 
				// 	$totalDishQtyMins = $sessDuration + ($sessDuration * ($calcBalQty*$servingsIncreasepercent/100));
				// }
				// if($sessQty == $sessMinQty) {
				//  	$totalDishQtyMins = $sessDuration; 
				// }

				// new logic start
				if($sessQty == 1) {
					$totalDishQtyMins = $sessDuration; 
				}
				if($sessQty > 1) {
					$calculateQty = $sessQty-1;
					$calculateMins = $calculateQty*15;
					$totalDishQtyMins = $sessDuration+$calculateMins; 
				}
				// new login ends
			}

			$totalAmount += $sessPrice*$sessQty;

			//$totalDuration += $sessCartVal['duration'];
			$totalDuration += $totalDishQtyMins;

			$sessServesupto += $sessQty*$sessCartVal['servingupto'];
		}

		$amountPercent    = (20 / 100) * $totalAmount;
		$totalAmountFrom  = $totalAmount-$amountPercent;
		$totalAmountTo    = $totalAmount+$amountPercent;

		$totalDurationinMins = $totalDuration*$days;
		$totalDurationinHrs  = round($totalDurationinMins/60, 2);

		$durationPercent    = (20 / 100) * $totalDurationinMins;

		$durationfrominMins = ceil($totalDurationinMins-$durationPercent); 
		$durationfrominHrs  = round($durationfrominMins/60, 2);

		$durationtoinMins   = ceil($totalDurationinMins+$durationPercent);
		$durationtoinHrs    = round($durationtoinMins/60, 2);


		$_SESSION['pf-cart']['setmenudetails']['totalDurationMins']  = $totalDurationinMins;
		$_SESSION['pf-cart']['setmenudetails']['totalDuration20']    = $durationPercent;
		$_SESSION['pf-cart']['setmenudetails']['durationFromMins']   = $durationfrominMins;
		$_SESSION['pf-cart']['setmenudetails']['durationToMins']     = $durationtoinMins;

		$_SESSION['pf-cart']['setmenudetails']['totalDurationHrs']   = $totalDurationinHrs;
		$_SESSION['pf-cart']['setmenudetails']['durationfrom']       = $durationfrominHrs;
		$_SESSION['pf-cart']['setmenudetails']['durationto']         = $durationtoinHrs;

		$_SESSION['pf-cart']['setmenudetails']['totalCost']          = ceil($totalAmount); //round($totalDurationinHrs*$hourcost);
		$_SESSION['pf-cart']['setmenudetails']['costfrom']           = ceil($totalAmountFrom); //ceil($durationfrominHrs*$hourcost);
		$_SESSION['pf-cart']['setmenudetails']['costto']             = ceil($totalAmountTo); //ceil($durationtoinHrs*$hourcost);

		$_SESSION['pf-cart']['setmenudetails']['servesupto']         = $sessServesupto;
		$totalcostfrom                                               = ceil($totalAmountFrom); //ceil($durationfrominHrs*$hourcost);
		$totalcostto                                                 = ceil($totalAmountTo); //ceil($durationtoinHrs*$hourcost);
		$_SESSION['pf-cart']['setmenudetails']['servesuptoCostfrom'] = ceil($totalcostfrom/$sessServesupto);
		$_SESSION['pf-cart']['setmenudetails']['servesuptoCostto']   = ceil($totalcostto/$sessServesupto);

		$_SESSION['pf-cart']['setmenudetails']['chefID'] = $chefID;
	}

		if($totalcostfrom <= 0 || $totalcostfrom == '') {
			echo '-- hrs/$--/$--/$--/$--';
			unset($_SESSION['pf-cart']['setmenu']); unset($_SESSION['pf-cart']['setmenudetails']); 
		}
		if($totalcostfrom >= 1) {
			$estTime          = ceil($durationfrominHrs).' hrs to '.ceil($durationtoinHrs).' hrs';

			//$estcost          = '$'.ceil($durationfrominHrs*$hourcost).' to $'.ceil($durationtoinHrs*$hourcost);
			$estcost          = '$'.ceil($totalAmountFrom).' to $'.ceil($totalAmountTo);

			$estcostPerSer    = '$'.ceil($totalcostfrom/$sessServesupto).' to $'.ceil($totalcostto/$sessServesupto);
			
			$actualCost1      =  ceil($totalAmount); //ceil($totalDurationinHrs*$hourcost);
			$actualCost       = '$'.number_format($actualCost1,2);

			$actualcostPerSer = ceil($totalAmount/$sessServesupto);
			$actualcostPerSer = '$'.number_format($actualcostPerSer,2);

			// $actualCost = '$--';
			// $actualcostPerSer = '$--';
			// echo $estTime.'/'.$estcost.'/'.$estcostPerSer;
			echo $estTime.'/'.$estcost.'/'.$estcostPerSer.'/'.$actualCost.'/'.$actualcostPerSer;
		}
}

if(isset($_GET['check']) && ($_GET['check'] = 'booking')) { 
	if(!isset($_SESSION['pf-cart']['setmenu'])) { echo 1; }
	if(isset($_SESSION['pf-cart']['setmenu']) && count($_SESSION['pf-cart']['setmenu']) > 0) { echo 0; }
	if(isset($_SESSION['pf-cart']['setmenu']) && count($_SESSION['pf-cart']['setmenu']) == 0) { echo 1; }
}

if(isset($_GET['days']) && isset($_GET['hcost']) && isset($_GET['update'])) { 
	$days     = $_GET['days'];
	$hourcost = $_GET['hcost'];

	if(isset($_SESSION['pf-cart']['setmenu']) && count($_SESSION['pf-cart']['setmenu']) > 0) {
		$totalDuration = 0;
		$sessCart = $_SESSION['pf-cart']['setmenu'];
		foreach($sessCart as $sessCartVal) {
			$totalDuration += $sessCartVal['duration'];
		}
		$totalDurationinMins = $totalDuration*$days;
		$totalDurationinHrs  = round($totalDurationinMins/60);

		$durationPercent    = (20 / 100) * $totalDurationinMins;

		$durationfrominMins = round($totalDurationinMins-$durationPercent);
		$durationfrominHrs  = ceil($durationfrominMins/60);

		$durationtoinMins   = round($totalDurationinMins+$durationPercent);
		$durationtoinHrs    = ceil($durationtoinMins/60);

		$_SESSION['pf-cart']['setmenudetails']['totalDurationMins'] = $totalDurationinMins;
		$_SESSION['pf-cart']['setmenudetails']['totalDuration30']   = $durationPercent;
		$_SESSION['pf-cart']['setmenudetails']['durationFromMins']  = $durationfrominMins;
		$_SESSION['pf-cart']['setmenudetails']['durationToMins']    = $durationtoinMins;

		$_SESSION['pf-cart']['setmenudetails']['totalDurationHrs']  = $totalDurationinHrs;
		$_SESSION['pf-cart']['setmenudetails']['durationfrom']      = ceil($durationfrominHrs);
		$_SESSION['pf-cart']['setmenudetails']['durationto']        = ceil($durationtoinHrs);

		$_SESSION['pf-cart']['setmenudetails']['totalCost']         = $totalDurationinHrs*$hourcost;
		$_SESSION['pf-cart']['setmenudetails']['costfrom']          = ceil($durationfrominHrs*$hourcost);
		$_SESSION['pf-cart']['setmenudetails']['costto']            = ceil($durationtoinHrs*$hourcost);
	}
}




if(isset($_GET['chefuid']) && isset($_GET['daterange'])) {
	$chefuid       = $_GET['chefuid'];
	$selecteddate = $_GET['daterange'];
	$selecteddateArr  = explode(" to " , $selecteddate);
	$dateFrom = $selecteddateArr[0];
	$dateTo   = $selecteddateArr[1];
	$dateTo7 = date('Y-m-d', strtotime($dateFrom. ' + 6 days'));

	$chefSql   = $mysqli->query("SELECT * FROM ppl_chef WHERE chefUniqueID LIKE '$chefuid' AND chefRegisterDone=1 AND chefActive='Active' AND chefFlag=1");
    $chefCount = mysqli_num_rows($chefSql);
    if($chefCount == 0) {
    	unset($_SESSION['slots']);
        return 0; exit;
    }
    if($chefCount == 1) {
		$chefRow        = mysqli_fetch_array($chefSql);
		$chefID         = $chefRow['chefID'];
		$chefSlotSql    = $mysqli->query("SELECT * FROM chef_availability WHERE chefID='$chefID' AND availabilityFlag=1");
		$chefSlotRow    = mysqli_fetch_array($chefSlotSql);
		// $availableSlots = $chefSlotRow[$fieldName];
		$_SESSION['slots']['chefID']       = $chefID;
		$_SESSION['slots']['chefUID']      = $chefuid;
		$_SESSION['slots']['selecteddate'] = $selecteddate;
		$_SESSION['slots']['selectedDateFrom']   = $dateFrom;
		 if($dateTo == '') { $dateTo = $dateFrom; }
		$_SESSION['slots']['selectedDateTo']     = $dateTo7; //$dateTo;
		$_SESSION['slots']['selectedDateTo7']    = $dateTo7;
		 return 1; exit;
    }
}

if(isset($_GET['unset2date'])) {
    unset($_SESSION['slots1']); exit;
}
?>