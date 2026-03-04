<?php


if(isset($_SESSION['pf-customerDetails'])) { $pgvisitCustomerID = $_SESSION['pf-customerDetails']['customerID']; }
if(!isset($_SESSION['pf-customerDetails'])) { $pgvisitCustomerID = 0; }
    $pgvisitIP        = $_SERVER['REMOTE_ADDR'];
    $pgvisitPageURI   = 'https://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
    $pgvisitPageName  = basename($_SERVER['PHP_SELF']);
    $pgvisitStartTime = date("Y-m-d H:i:s");
    $pgvisitDetails   = $_SERVER['HTTP_USER_AGENT'];

    $isMob            = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile")); 
    $isTab            = is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "tablet")); 
    if($isMob){   
      if($isTab) {  $pgvisitDevice  = 'Tablet'; } else { $pgvisitDevice = 'Mobile';  } 
    }
    else { $pgvisitDevice = 'Desktop'; } 

     $pgvisitBrowser = getBrowser();  
     $pgvisitOS      = getOS();
 
     $visitorUIDSess = $_SESSION['hk-visitor'];
     $pgvisitSql     = $mysqli->query("SELECT * FROM history_page_visit WHERE pgvisitUniqueID LIKE '$visitorUIDSess'");
     $pgvisitCount   = mysqli_num_rows($pgvisitSql); 

    if($pgvisitCount == 1) {

       $pgvisitRow          = mysqli_fetch_array($pgvisitSql);
       $pgvisitStartTimeOld = $pgvisitRow['pgvisitStartTime'];
       $pgvisitEndTime      = date("Y-m-d H:i:s");

       $datetime1           = new DateTime($pgvisitStartTimeOld);
       $datetime2           = new DateTime($pgvisitEndTime);
       $interval            = $datetime1->diff($datetime2);
       $pgvisitDuration     = ($interval->format('%h')*60) + $interval->format('%i')." Min";

       $updatePageHistory = $mysqli->query("UPDATE history_page_visit SET pgvisitEndTime='$pgvisitEndTime', pgvisitDuration='$pgvisitDuration' WHERE pgvisitUniqueID LIKE '$visitorUIDSess'"); 
    }  

      $pgvisitUniqueID        =  date("YmdHis").'-'.rand('10000','99999'); 
      $_SESSION['hk-visitor'] = $pgvisitUniqueID;
      $pgvisitEndTime         = "0000-00-00 00:00:00";
      $pgvisitDuration        = "0 Min";

      $insertPageHistory = $mysqli->query("INSERT INTO history_page_visit (pgvisitCustomerID, pgvisitIP, pgvisitPageURI, pgvisitPageName, pgvisitStartTime, pgvisitEndTime, pgvisitDuration, pgvisitBrowser, pgvisitOS, pgvisitDevice, pgvisitDetails, pgvisitUniqueID, pgvisitFlag) VALUES ('$pgvisitCustomerID', '$pgvisitIP', '$pgvisitPageURI', '$pgvisitPageName', '$pgvisitStartTime', '$pgvisitEndTime', '$pgvisitDuration', '$pgvisitBrowser', '$pgvisitOS', '$pgvisitDevice', '$pgvisitDetails', '$pgvisitUniqueID', '1')");

?>