<?php

session_start();  

$mysqli = new mysqli('localhost', 'uat2platesful_dbun_u2pf_user', 'A$5nu$+WgPRZfrSRLn', 'uat2platesful_dbn_uat2_website');
if ($mysqli->connect_error) {
    die('Error : (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
} 

// testing
if(isset($_GET['pmid']) && isset($_GET['pmcid']) && isset($_GET['pmdid']) && isset($_GET['action'])) {
    $pmid   = $_GET['pmid'];
    $pmcid  = $_GET['pmcid'];
    $pmdid  = $_GET['pmdid'];
    $action = $_GET['action'];

    $partymenuSql             = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID LIKE '$pmid'");
    $pmRow                    = mysqli_fetch_array($partymenuSql);
    $partymenuPerPersonCharge = (int)$pmRow['partymenuPerPersonCharge'];

    $pmcSql              = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseID=$pmcid");
    $pmcRow              = mysqli_fetch_assoc($pmcSql);
    $pmcourseType        = $pmcRow['pmcourseType'];
    $pmcourseMaxDishPick = $pmcRow['pmcourseMaxDishPick'];

    $pmdSql     = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishID=$pmdid");
    $pmdRow     = mysqli_fetch_assoc($pmdSql);
    $pmdishName = $pmdRow['pmdishName'];
    $pmdishCost = $pmdRow['pmdishCost'];

    if($action == 'Add') { $_SESSION['partymenu'][$pmid][$pmcid][$pmdid] = array("dishid"=>"$pmdid","dishname"=>"$pmdishName","cost"=>"$pmdishCost"); }

    if($action == 'Remove') { 
        if(isset($_SESSION['partymenu'][$pmid][$pmcid])) { 
          if(isset($_SESSION['partymenu'][$pmid][$pmcid][$pmdid])) { 
            unset($_SESSION['partymenu'][$pmid][$pmcid][$pmdid]); 
          }
        }  
    }

    if(isset($_SESSION['partymenu'][$pmid][$pmcid])) { 
        if(count($_SESSION['partymenu'][$pmid][$pmcid]) == 0){ unset($_SESSION['partymenu'][$pmid][$pmcid]); }
    }

    $totalCost = 0;


$menu = $_SESSION['partymenu'][$pmid];
    foreach ($menu as $key => $dishGroup) {
    if (!is_array($dishGroup)) {
        continue; // Skip non-array entries like 'dishtotalcost'
    }

    foreach ($dishGroup as $dish) {
        if (is_array($dish) && isset($dish['cost'])) {
            $totalCost += (float)$dish['cost'];
        }
    }
}


    $totalAmount = $partymenuPerPersonCharge+$totalCost;
    $totalAmount = number_format($totalAmount, 2);
    $_SESSION['partymenu'][$pmid]['dishtotalcost'] =  $totalAmount;
    
     if($totalCost == 0 || $totalCost == '') { $_SESSION['partymenu'][$pmid]['dishtotalcost'] = 0; }

     if(isset($_SESSION['partymenu'][$pmid][$pmcid])) {
        $ccount = count($_SESSION['partymenu'][$pmid][$pmcid]);
       // echo count($_SESSION['partymenu'][$pmid][$pmcid]).'/'.$totalAmount;
     }
     if(!isset($_SESSION['partymenu'][$pmid][$pmcid])) {
         $ccount = 0;
         //echo '0/--';
     }

     if($totalCost > 0) { $totalAmountShow = $totalAmount; }
     if($totalCost <= 0) { $totalAmountShow = '--'; }

     echo  $ccount.'/'.$totalAmountShow;

    // echo isset($_SESSION['partymenu'][$pmid][$pmcid]) ? count($_SESSION['partymenu'][$pmid][$pmcid]).'/'.$totalAmount : 0.'/--';
    // return true;
}
// testing


if(isset($_GET['pmid']) && isset($_GET['pmcid']) && isset($_GET['pmdid']) && isset($_GET['cost']) && isset($_GET['action'])) {
    $pmid   = $_GET['pmid'];
    $pmcid  = $_GET['pmcid'];
    $pmdid  = $_GET['pmdid'];
    $cost   = $_GET['cost'];
    $action = $_GET['action'];

    $partymenuSql             = $mysqli->query("SELECT * FROM party_menu WHERE partymenuUniqueID LIKE '$pmid'");
    $pmRow                    = mysqli_fetch_array($partymenuSql);
    $partymenuPerPersonCharge = trim($pmRow['partymenuPerPersonCharge']);

    $pmcSql              = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseID=$pmcid");
    $pmcRow              = mysqli_fetch_assoc($pmcSql);
    $pmcourseType        = $pmcRow['pmcourseType'];
    $pmcourseMaxDishPick = $pmcRow['pmcourseMaxDishPick'];

    $pmdSql     = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishID=$pmdid");
    $pmdRow     = mysqli_fetch_assoc($pmdSql);
    $pmdishName = $pmdRow['pmdishName'];

    if($action == 'Add') { $_SESSION['partymenu'][$pmid][$pmcid][$pmdid] = array("dishid"=>"$pmdid","dishname"=>"$pmdishName","cost"=>"$cost"); }

    if($action == 'Remove') { 
        if(isset($_SESSION['partymenu'][$pmid][$pmcid])) { 
          if(isset($_SESSION['partymenu'][$pmid][$pmcid][$pmdid])) { 
            unset($_SESSION['partymenu'][$pmid][$pmcid][$pmdid]); 
          }
        }  
    }

    if(isset($_SESSION['partymenu'][$pmid][$pmcid])) { 
        if(count($_SESSION['partymenu'][$pmid][$pmcid]) == 0){ unset($_SESSION['partymenu'][$pmid][$pmcid]); }
    }

    $totalCost = 0;
    // foreach ($_SESSION['partymenu'] as $pmidkey => $partyval) {  
    //     if($pmidkey == $pmid) {
    //         foreach ($partyval as $pmcidkey => $categoryval) {

    //             if ($categoryval === 'dishtotalcost') {
    //         continue; // Skip the total cost key
    //     }

    //             foreach ($categoryval as $pmdidkey => $dishval) {
    //                 $totalCost += $dishval['cost'];
    //             }
    //         } 
    //     }
    // }


$menu = $_SESSION['partymenu'][$pmid];
    foreach ($menu as $key => $dishGroup) {
    if (!is_array($dishGroup)) {
        continue; // Skip non-array entries like 'dishtotalcost'
    }

    foreach ($dishGroup as $dish) {
        if (is_array($dish) && isset($dish['cost'])) {
            $totalCost += (float)$dish['cost'];
        }
    }
}


// echo "<pre>"; print_r($_SESSION['partymenu']);

// $menu = $_SESSION['partymenu'][$pmid];

// $totalCost = 0;
//  echo "<pre>"; print_r($menu); 
// foreach ($menu as $party) {

//     foreach ($party as $key => $value) {
//         if ($key === 'dishtotalcost') {
//             continue; // Skip the total cost key
//         }

//         foreach ($value as $dish) {
//             // if (isset($dish['cost'])) {
//                 // $total += floatval($dish['cost']);
//                 $totalCost += $dish['cost'];
//             // }
//         } 
//     }
// }
// echo $totalCost; exit;

    $totalAmount = $partymenuPerPersonCharge+$totalCost;
    $totalAmount = number_format($totalAmount, 2);
    $_SESSION['partymenu'][$pmid]['dishtotalcost'] =  $totalAmount;
    
     if($totalCost == 0 || $totalCost == '') { $_SESSION['partymenu'][$pmid]['dishtotalcost'] = 0; }

    echo isset($_SESSION['partymenu'][$pmid][$pmcid]) ? count($_SESSION['partymenu'][$pmid][$pmcid]) : 0;
    //return true;
}



if(isset($_GET['validatepmid'])) {
    $validatepmid = $_GET['validatepmid'];
    $countPicked  = 0; $courseCountSess = 0;
    $partymenuErrorMsg = '';
    $pmcSql  = $mysqli->query("SELECT * FROM party_menu_course WHERE partymenuUniqueID LIKE '$validatepmid' AND pmcourseFlag=1 AND pmcourseActiveStatus='Active'");
    while($pmcRow = mysqli_fetch_assoc($pmcSql)) {
       $pmcourseID          = $pmcRow['pmcourseID'];
       $pmcourseName        = $pmcRow['pmcourseName'];
       $pmcourseType        = $pmcRow['pmcourseType'];
       $pmcourseMaxDishPick = $pmcRow['pmcourseMaxDishPick'];
    
       $courseCountSess = isset($_SESSION['partymenu'][$validatepmid][$pmcourseID]) ? count($_SESSION['partymenu'][$validatepmid][$pmcourseID]) : 0;
        
    if($pmcourseType == 'Mandatory') {
            if ($courseCountSess < $pmcourseMaxDishPick) {
                $partymenuErrorMsg .= 'Select min. '.$pmcourseMaxDishPick.' in '.$pmcourseName.' <br>';
                $countPicked += 1;
            }
        }
    }
    
    echo (int)$countPicked.'-'.$partymenuErrorMsg;
}
?>