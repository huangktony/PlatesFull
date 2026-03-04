<?php
include('include-config.php');
$pageTitle = 'Admin Dashboard';

$msg = $fmsg = ""; 
if(isset($_GET['insmsg']) && $_GET['insmsg'] == 'success'){ $msg = 'Details added successfully!'; }
if(isset($_GET['upmsg']) && $_GET['upmsg'] == 'success'){ $msg = 'Details updated successfully!'; }
if(isset($_GET['msg']) && $_GET['msg'] == 'failed'){ $fmsg = 'Something went wrong. Try again!'; }

$cityseoIDVal = 0; $cityseoCityIDVal = ''; $cityseoTitleVal = $cityseoDescriptionVal = $cityseoRobotsVal = '';
$cityseoTypeVal = $cityseoImageURLVal = '';
$cityseoKeywordsVal = '';
$cityseoLocalParagraphVal = '';
$cityseoChipsVal = '';
$cityseoOutboundURLVal = '';
$cityseoOutboundAnchorVal = '';
$cityseoFaqJsonVal = '';
$cityseoContentHtmlVal = '';
$cityseoContentBulletsJsonVal = '';
$cityseoInternalLinkURLVal = '';
$cityseoInternalLinkAnchorVal = '';

$cityseoPrivateTitleVal = $cityseoPrivateDescriptionVal = $cityseoPrivateKeywordsVal = '';
$cityseoPrivateContentHtmlVal = $cityseoPrivateContentBulletsJsonVal = '';
$cityseoPrivateInternalLinkURLVal = $cityseoPrivateInternalLinkAnchorVal = '';

$cityseoBacheloretteTitleVal = $cityseoBacheloretteDescriptionVal = $cityseoBacheloretteKeywordsVal = '';
$cityseoBacheloretteContentHtmlVal = $cityseoBacheloretteContentBulletsJsonVal = '';
$cityseoBacheloretteInternalLinkURLVal = $cityseoBacheloretteInternalLinkAnchorVal = '';

$cityseoCorporateTitleVal = $cityseoCorporateDescriptionVal = $cityseoCorporateKeywordsVal = '';
$cityseoCorporateContentHtmlVal = $cityseoCorporateContentBulletsJsonVal = '';
$cityseoCorporateInternalLinkURLVal = $cityseoCorporateInternalLinkAnchorVal = '';

$cityseoAirbnbTitleVal = $cityseoAirbnbDescriptionVal = $cityseoAirbnbKeywordsVal = '';
$cityseoAirbnbContentHtmlVal = $cityseoAirbnbContentBulletsJsonVal = '';
$cityseoAirbnbInternalLinkURLVal = $cityseoAirbnbInternalLinkAnchorVal = '';

if(isset($_POST['submit'])) {
    $cityseoID           = $_POST['cityseoID'];
    $cityseoCityID       = $_POST['cityseoCityID'];
    $cityseoTitle        = $mysqli->real_escape_string($_POST['cityseoTitle']);
    $cityseoDescription  = $mysqli->real_escape_string($_POST['cityseoDescription']);
    $cityseoKeywords     = $mysqli->real_escape_string($_POST['cityseoKeywords']);
    $cityseoRobots       = $mysqli->real_escape_string($_POST['cityseoRobots']);
    $cityseoType         = $mysqli->real_escape_string($_POST['cityseoType']);
    $cityseoImageURL     = $mysqli->real_escape_string($_POST['cityseoImageURL']);
    $cityseoActive       = 'Active';
    $cityseoModifiedBy   = $_SESSION['pfd-details']['userID'];
    $cityseoAddedBy      = $_SESSION['pfd-details']['userID'];
    $cityseoCreatedDate  = date('Y-m-d H:i:s'); 
    $cityseoModifiedDate = date('Y-m-d H:i:s'); 
    $cityseoStatus       = 1;
    $cityseoFlag         = 1;
    // NEW fields
    $cityseoLocalParagraph = $mysqli->real_escape_string($_POST['cityseoLocalParagraph'] ?? '');
    $cityseoChips          = $mysqli->real_escape_string($_POST['cityseoChips'] ?? '');
    $cityseoOutboundURL    = $mysqli->real_escape_string($_POST['cityseoOutboundURL'] ?? '');
    $cityseoOutboundAnchor = $mysqli->real_escape_string($_POST['cityseoOutboundAnchor'] ?? '');
$cityseoFaqJson = trim($_POST['cityseoFaqJson'] ?? '');

if ($cityseoFaqJson !== '') {
    json_decode($cityseoFaqJson, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $cityseoFaqJson = '';  // invalid JSON, clear it
    }
}

// escape AFTER validation
$cityseoFaqJson = $mysqli->real_escape_string($cityseoFaqJson);

$cityseoContentHtml = $mysqli->real_escape_string($_POST['cityseoContentHtml'] ?? '');
$cityseoContentBulletsJson = trim($_POST['cityseoContentBulletsJson'] ?? '');
$cityseoInternalLinkURL = $mysqli->real_escape_string($_POST['cityseoInternalLinkURL'] ?? '');
$cityseoInternalLinkAnchor = $mysqli->real_escape_string($_POST['cityseoInternalLinkAnchor'] ?? '');

// Validate bullets JSON (optional: keep invalid JSON but better to blank it)

if ($cityseoContentBulletsJson !== '') {
  json_decode($cityseoContentBulletsJson, true);
  if (json_last_error() !== JSON_ERROR_NONE) {
    $cityseoContentBulletsJson = '';
  }
}
$cityseoContentBulletsJson = $mysqli->real_escape_string($cityseoContentBulletsJson);

        // PRIVATE
        $cityseoPrivateTitle = $mysqli->real_escape_string($_POST['cityseoPrivateTitle'] ?? '');
        $cityseoPrivateDescription = $mysqli->real_escape_string($_POST['cityseoPrivateDescription'] ?? '');
        $cityseoPrivateKeywords = $mysqli->real_escape_string($_POST['cityseoPrivateKeywords'] ?? '');
        $cityseoPrivateContentHtml = $mysqli->real_escape_string($_POST['cityseoPrivateContentHtml'] ?? '');
        $cityseoPrivateContentBulletsJson = $mysqli->real_escape_string($_POST['cityseoPrivateContentBulletsJson'] ?? '');
        $cityseoPrivateInternalLinkURL = $mysqli->real_escape_string($_POST['cityseoPrivateInternalLinkURL'] ?? '');
        $cityseoPrivateInternalLinkAnchor = $mysqli->real_escape_string($_POST['cityseoPrivateInternalLinkAnchor'] ?? '');
        
        // BACHELORETTE
        $cityseoBacheloretteTitle = $mysqli->real_escape_string($_POST['cityseoBacheloretteTitle'] ?? '');
        $cityseoBacheloretteDescription = $mysqli->real_escape_string($_POST['cityseoBacheloretteDescription'] ?? '');
        $cityseoBacheloretteKeywords = $mysqli->real_escape_string($_POST['cityseoBacheloretteKeywords'] ?? '');
        $cityseoBacheloretteContentHtml = $mysqli->real_escape_string($_POST['cityseoBacheloretteContentHtml'] ?? '');
        $cityseoBacheloretteContentBulletsJson = $mysqli->real_escape_string($_POST['cityseoBacheloretteContentBulletsJson'] ?? '');
        $cityseoBacheloretteInternalLinkURL = $mysqli->real_escape_string($_POST['cityseoBacheloretteInternalLinkURL'] ?? '');
        $cityseoBacheloretteInternalLinkAnchor = $mysqli->real_escape_string($_POST['cityseoBacheloretteInternalLinkAnchor'] ?? '');
        
        // CORPORATE
        $cityseoCorporateTitle = $mysqli->real_escape_string($_POST['cityseoCorporateTitle'] ?? '');
        $cityseoCorporateDescription = $mysqli->real_escape_string($_POST['cityseoCorporateDescription'] ?? '');
        $cityseoCorporateKeywords = $mysqli->real_escape_string($_POST['cityseoCorporateKeywords'] ?? '');
        $cityseoCorporateContentHtml = $mysqli->real_escape_string($_POST['cityseoCorporateContentHtml'] ?? '');
        $cityseoCorporateContentBulletsJson = $mysqli->real_escape_string($_POST['cityseoCorporateContentBulletsJson'] ?? '');
        $cityseoCorporateInternalLinkURL = $mysqli->real_escape_string($_POST['cityseoCorporateInternalLinkURL'] ?? '');
        $cityseoCorporateInternalLinkAnchor = $mysqli->real_escape_string($_POST['cityseoCorporateInternalLinkAnchor'] ?? '');
        
        // AIRBNB
        $cityseoAirbnbTitle = $mysqli->real_escape_string($_POST['cityseoAirbnbTitle'] ?? '');
        $cityseoAirbnbDescription = $mysqli->real_escape_string($_POST['cityseoAirbnbDescription'] ?? '');
        $cityseoAirbnbKeywords = $mysqli->real_escape_string($_POST['cityseoAirbnbKeywords'] ?? '');
        $cityseoAirbnbContentHtml = $mysqli->real_escape_string($_POST['cityseoAirbnbContentHtml'] ?? '');
        $cityseoAirbnbContentBulletsJson = $mysqli->real_escape_string($_POST['cityseoAirbnbContentBulletsJson'] ?? '');
        $cityseoAirbnbInternalLinkURL = $mysqli->real_escape_string($_POST['cityseoAirbnbInternalLinkURL'] ?? '');
        $cityseoAirbnbInternalLinkAnchor = $mysqli->real_escape_string($_POST['cityseoAirbnbInternalLinkAnchor'] ?? '');
        
        
        function pf_validate_json_array_or_blank($json) {
              $json = trim((string)$json);
              if ($json === '') return '';
              json_decode($json, true);
              return (json_last_error() === JSON_ERROR_NONE) ? $json : '';
            }
            
            $cityseoPrivateContentBulletsJson      = $mysqli->real_escape_string(pf_validate_json_array_or_blank($_POST['cityseoPrivateContentBulletsJson'] ?? ''));
            $cityseoBacheloretteContentBulletsJson = $mysqli->real_escape_string(pf_validate_json_array_or_blank($_POST['cityseoBacheloretteContentBulletsJson'] ?? ''));
            $cityseoCorporateContentBulletsJson    = $mysqli->real_escape_string(pf_validate_json_array_or_blank($_POST['cityseoCorporateContentBulletsJson'] ?? ''));
            $cityseoAirbnbContentBulletsJson       = $mysqli->real_escape_string(pf_validate_json_array_or_blank($_POST['cityseoAirbnbContentBulletsJson'] ?? ''));

    $redirectCBPage = 'adm-manage-cities-seo.php';

    $seoSqlcb = $mysqli->query("SELECT * FROM website_city_seo WHERE cityseoCityID='$cityseoCityID' AND cityseoFlag=1");

    if($cityseoID == 0 && mysqli_num_rows($seoSqlcb) == 0) {
        $insertSql = $mysqli->query("INSERT INTO website_city_seo (cityseoCityID, cityseoTitle, cityseoDescription, cityseoKeywords, cityseoRobots, cityseoType, cityseoImageURL, cityseoActive, cityseoAddedBy, cityseoModifiedBy, cityseoCreatedDate, cityseoModifiedDate, cityseoStatus, cityseoFlag, cityseoLocalParagraph, cityseoChips, cityseoOutboundURL, cityseoOutboundAnchor, cityseoFaqJson,cityseoContentHtml, cityseoContentBulletsJson, cityseoInternalLinkURL, cityseoInternalLinkAnchor, cityseoPrivateTitle, cityseoPrivateDescription, cityseoPrivateKeywords, cityseoPrivateContentHtml, cityseoPrivateContentBulletsJson, cityseoPrivateInternalLinkURL, cityseoPrivateInternalLinkAnchor
, cityseoBacheloretteTitle, cityseoBacheloretteDescription, cityseoBacheloretteKeywords, cityseoBacheloretteContentHtml, cityseoBacheloretteContentBulletsJson, cityseoBacheloretteInternalLinkURL, cityseoBacheloretteInternalLinkAnchor
, cityseoCorporateTitle, cityseoCorporateDescription, cityseoCorporateKeywords, cityseoCorporateContentHtml, cityseoCorporateContentBulletsJson, cityseoCorporateInternalLinkURL, cityseoCorporateInternalLinkAnchor
, cityseoAirbnbTitle, cityseoAirbnbDescription, cityseoAirbnbKeywords, cityseoAirbnbContentHtml, cityseoAirbnbContentBulletsJson, cityseoAirbnbInternalLinkURL, cityseoAirbnbInternalLinkAnchor) VALUES ('$cityseoCityID', '$cityseoTitle', '$cityseoDescription', '$cityseoKeywords', '$cityseoRobots', '$cityseoType', '$cityseoImageURL', '$cityseoActive', '$cityseoAddedBy', '$cityseoModifiedBy', '$cityseoCreatedDate', '$cityseoModifiedDate', '$cityseoStatus', '$cityseoFlag','$cityseoLocalParagraph', '$cityseoChips', '$cityseoOutboundURL', '$cityseoOutboundAnchor', '$cityseoFaqJson','$cityseoContentHtml', '$cityseoContentBulletsJson', '$cityseoInternalLinkURL', '$cityseoInternalLinkAnchor','$cityseoPrivateTitle', '$cityseoPrivateDescription', '$cityseoPrivateKeywords', '$cityseoPrivateContentHtml', '$cityseoPrivateContentBulletsJson', '$cityseoPrivateInternalLinkURL', '$cityseoPrivateInternalLinkAnchor'
, '$cityseoBacheloretteTitle', '$cityseoBacheloretteDescription', '$cityseoBacheloretteKeywords', '$cityseoBacheloretteContentHtml', '$cityseoBacheloretteContentBulletsJson', '$cityseoBacheloretteInternalLinkURL', '$cityseoBacheloretteInternalLinkAnchor'
, '$cityseoCorporateTitle', '$cityseoCorporateDescription', '$cityseoCorporateKeywords', '$cityseoCorporateContentHtml', '$cityseoCorporateContentBulletsJson', '$cityseoCorporateInternalLinkURL', '$cityseoCorporateInternalLinkAnchor'
, '$cityseoAirbnbTitle', '$cityseoAirbnbDescription', '$cityseoAirbnbKeywords', '$cityseoAirbnbContentHtml', '$cityseoAirbnbContentBulletsJson', '$cityseoAirbnbInternalLinkURL', '$cityseoAirbnbInternalLinkAnchor')");
        if($insertSql == true) {
            header("location:$redirectCBPage?insmsg=success");
        } else {
            header("location:$redirectCBPage?msg=failed");
        }
    }

    if($cityseoID > 0 && mysqli_num_rows($seoSqlcb) > 0) {
        $updateSql = $mysqli->query("UPDATE website_city_seo SET cityseoTitle='$cityseoTitle', cityseoDescription='$cityseoDescription', cityseoKeywords='$cityseoKeywords', cityseoRobots='$cityseoRobots', cityseoType='$cityseoType', cityseoImageURL='$cityseoImageURL', cityseoActive='$cityseoActive', cityseoModifiedBy='$cityseoModifiedBy', cityseoModifiedDate='$cityseoModifiedDate', cityseoStatus='$cityseoStatus', cityseoFlag='$cityseoFlag', cityseoLocalParagraph='$cityseoLocalParagraph',cityseoChips='$cityseoChips',cityseoOutboundURL='$cityseoOutboundURL',cityseoOutboundAnchor='$cityseoOutboundAnchor',cityseoFaqJson='$cityseoFaqJson', cityseoContentHtml='$cityseoContentHtml',cityseoContentBulletsJson='$cityseoContentBulletsJson',cityseoInternalLinkURL='$cityseoInternalLinkURL',cityseoInternalLinkAnchor='$cityseoInternalLinkAnchor'
        ,cityseoPrivateTitle='$cityseoPrivateTitle',
cityseoPrivateDescription='$cityseoPrivateDescription',
cityseoPrivateKeywords='$cityseoPrivateKeywords',
cityseoPrivateContentHtml='$cityseoPrivateContentHtml',
cityseoPrivateContentBulletsJson='$cityseoPrivateContentBulletsJson',
cityseoPrivateInternalLinkURL='$cityseoPrivateInternalLinkURL',
cityseoPrivateInternalLinkAnchor='$cityseoPrivateInternalLinkAnchor',

cityseoBacheloretteTitle='$cityseoBacheloretteTitle',
cityseoBacheloretteDescription='$cityseoBacheloretteDescription',
cityseoBacheloretteKeywords='$cityseoBacheloretteKeywords',
cityseoBacheloretteContentHtml='$cityseoBacheloretteContentHtml',
cityseoBacheloretteContentBulletsJson='$cityseoBacheloretteContentBulletsJson',
cityseoBacheloretteInternalLinkURL='$cityseoBacheloretteInternalLinkURL',
cityseoBacheloretteInternalLinkAnchor='$cityseoBacheloretteInternalLinkAnchor',

cityseoCorporateTitle='$cityseoCorporateTitle',
cityseoCorporateDescription='$cityseoCorporateDescription',
cityseoCorporateKeywords='$cityseoCorporateKeywords',
cityseoCorporateContentHtml='$cityseoCorporateContentHtml',
cityseoCorporateContentBulletsJson='$cityseoCorporateContentBulletsJson',
cityseoCorporateInternalLinkURL='$cityseoCorporateInternalLinkURL',
cityseoCorporateInternalLinkAnchor='$cityseoCorporateInternalLinkAnchor',

cityseoAirbnbTitle='$cityseoAirbnbTitle',
cityseoAirbnbDescription='$cityseoAirbnbDescription',
cityseoAirbnbKeywords='$cityseoAirbnbKeywords',
cityseoAirbnbContentHtml='$cityseoAirbnbContentHtml',
cityseoAirbnbContentBulletsJson='$cityseoAirbnbContentBulletsJson',
cityseoAirbnbInternalLinkURL='$cityseoAirbnbInternalLinkURL',
cityseoAirbnbInternalLinkAnchor='$cityseoAirbnbInternalLinkAnchor' WHERE cityseoID=$cityseoID");
        if($updateSql == true) {
            header("location:$redirectCBPage?upmsg=success");
        } else {
            header("location:$redirectCBPage?msg=failed");
        }
    }
}


if(isset($_GET['eid'])){
    $buttonName       = 'Update';
    $pageTitle        = 'Update City SEO | Admin Dashboard';
    $cityseoIDVal = (int)$_GET['eid'];

    $citySeoSql       = $mysqli->query("SELECT * FROM website_city_seo WHERE cityseoID='$cityseoIDVal'");
    $citySeoSqlCount  = mysqli_num_rows($citySeoSql);
    
    if($citySeoSqlCount == 1) {
        $citySeoRow           = mysqli_fetch_array($citySeoSql);
        $cityseoCityIDVal        = trim($citySeoRow['cityseoCityID']);
        $cityseoTitleVal         = trim($citySeoRow['cityseoTitle']);
        $cityseoDescriptionVal   = trim($citySeoRow['cityseoDescription']);
        $cityseoKeywordsVal      = trim($citySeoRow['cityseoKeywords']);
        $cityseoRobotsVal        = trim($citySeoRow['cityseoRobots']);
        $cityseoTypeVal          = trim($citySeoRow['cityseoType']);
        $cityseoImageURLVal      = trim($citySeoRow['cityseoImageURL']);
       $cityseoLocalParagraphVal = trim($citySeoRow['cityseoLocalParagraph'] ?? '');
        $cityseoChipsVal          = trim($citySeoRow['cityseoChips'] ?? '');
        $cityseoOutboundURLVal    = trim($citySeoRow['cityseoOutboundURL'] ?? '');
        $cityseoOutboundAnchorVal = trim($citySeoRow['cityseoOutboundAnchor'] ?? '');
        $cityseoFaqJsonVal        = trim($citySeoRow['cityseoFaqJson'] ?? '');
        
        $cityseoContentHtmlVal = trim($citySeoRow['cityseoContentHtml'] ?? '');
        $cityseoContentBulletsJsonVal          = trim($citySeoRow['cityseoContentBulletsJson'] ?? '');
        $cityseoOutboundURLVal    = trim($citySeoRow['cityseoOutboundURL'] ?? '');
        $cityseoInternalLinkURLVal = trim($citySeoRow['cityseoInternalLinkURL'] ?? '');
        $cityseoInternalLinkAnchorVal        = trim($citySeoRow['cityseoInternalLinkAnchor'] ?? '');
        // PRIVATE
        $cityseoPrivateTitleVal = trim($citySeoRow['cityseoPrivateTitle'] ?? '');
        $cityseoPrivateDescriptionVal = trim($citySeoRow['cityseoPrivateDescription'] ?? '');
        $cityseoPrivateKeywordsVal = trim($citySeoRow['cityseoPrivateKeywords'] ?? '');
        $cityseoPrivateContentHtmlVal = trim($citySeoRow['cityseoPrivateContentHtml'] ?? '');
        $cityseoPrivateContentBulletsJsonVal = trim($citySeoRow['cityseoPrivateContentBulletsJson'] ?? '');
        $cityseoPrivateInternalLinkURLVal = trim($citySeoRow['cityseoPrivateInternalLinkURL'] ?? '');
        $cityseoPrivateInternalLinkAnchorVal = trim($citySeoRow['cityseoPrivateInternalLinkAnchor'] ?? '');
        
        // BACHELORETTE
        $cityseoBacheloretteTitleVal = trim($citySeoRow['cityseoBacheloretteTitle'] ?? '');
        $cityseoBacheloretteDescriptionVal = trim($citySeoRow['cityseoBacheloretteDescription'] ?? '');
        $cityseoBacheloretteKeywordsVal = trim($citySeoRow['cityseoBacheloretteKeywords'] ?? '');
        $cityseoBacheloretteContentHtmlVal = trim($citySeoRow['cityseoBacheloretteContentHtml'] ?? '');
        $cityseoBacheloretteContentBulletsJsonVal = trim($citySeoRow['cityseoBacheloretteContentBulletsJson'] ?? '');
        $cityseoBacheloretteInternalLinkURLVal = trim($citySeoRow['cityseoBacheloretteInternalLinkURL'] ?? '');
        $cityseoBacheloretteInternalLinkAnchorVal = trim($citySeoRow['cityseoBacheloretteInternalLinkAnchor'] ?? '');
        
        // CORPORATE
        $cityseoCorporateTitleVal = trim($citySeoRow['cityseoCorporateTitle'] ?? '');
        $cityseoCorporateDescriptionVal = trim($citySeoRow['cityseoCorporateDescription'] ?? '');
        $cityseoCorporateKeywordsVal = trim($citySeoRow['cityseoCorporateKeywords'] ?? '');
        $cityseoCorporateContentHtmlVal = trim($citySeoRow['cityseoCorporateContentHtml'] ?? '');
        $cityseoCorporateContentBulletsJsonVal = trim($citySeoRow['cityseoCorporateContentBulletsJson'] ?? '');
        $cityseoCorporateInternalLinkURLVal = trim($citySeoRow['cityseoCorporateInternalLinkURL'] ?? '');
        $cityseoCorporateInternalLinkAnchorVal = trim($citySeoRow['cityseoCorporateInternalLinkAnchor'] ?? '');
        
        // AIRBNB
        $cityseoAirbnbTitleVal = trim($citySeoRow['cityseoAirbnbTitle'] ?? '');
        $cityseoAirbnbDescriptionVal = trim($citySeoRow['cityseoAirbnbDescription'] ?? '');
        $cityseoAirbnbKeywordsVal = trim($citySeoRow['cityseoAirbnbKeywords'] ?? '');
        $cityseoAirbnbContentHtmlVal = trim($citySeoRow['cityseoAirbnbContentHtml'] ?? '');
        $cityseoAirbnbContentBulletsJsonVal = trim($citySeoRow['cityseoAirbnbContentBulletsJson'] ?? '');
        $cityseoAirbnbInternalLinkURLVal = trim($citySeoRow['cityseoAirbnbInternalLinkURL'] ?? '');
        $cityseoAirbnbInternalLinkAnchorVal = trim($citySeoRow['cityseoAirbnbInternalLinkAnchor'] ?? '');
    }
    if($citySeoSqlCount == 0) {
         header("Location: adm-manage-cities-seo.php?msg=noedit");
         exit;
    }
}


?>

<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="horizontal-menu-template-no-customizer">

<?php include('include-header.php'); ?>
<style>
.pf-sticky-side {
  position: sticky;
  top: 90px;
  align-self: flex-start;
}

.pf-sticky-side .card-datatable {
  max-height: 75vh;
  overflow: auto;
}
</style>

<body>

    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">

            <!-- Navbar -->
           <?php include('include-adm-navbar.php'); ?>
            <!---->

            <!-- Main Layout -->
            <main class="layout-page">
                <div class="content-wrapper">
                
                    <!-- Topbar Menu -->
                    <?php include('include-adm-sidebar.php'); ?>
                    <!---->
                
                    <!-- Main Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-3">Manage Cities SEO Meta Tags</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="manageSeoForm" name="manageSeoForm" action="adm-manage-cities-seo.php" method="POST">
                                        <div class="row mb-3">
                                            <?php if($msg != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $msg; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>

                                            <?php if($fmsg != '') { ?>
                                            <div class="alert alert-primary alert-dismissible" role="alert">
                                                <?php echo $fmsg; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php } ?>

                                    <?php $cityseoCityIDCheck = array();
                                            $seoSqlCheck = $mysqli->query("SELECT * FROM website_city_seo WHERE cityseoFlag=1");
                                            while($seoRowCheck = mysqli_fetch_array($seoSqlCheck)){
                                                $cityseoIDCheck     = $seoRowCheck['cityseoID'];
                                                $cityseoCityIDCheck[] = $seoRowCheck['cityseoCityID'];
                                            } ?>
                                           
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label for="chefCity" class="form-label">City</label>
                                                    <select type="text"  required class="select2 form-select"  id="cityseoCityID" name="cityseoCityID">
                                                        <option value="">Select a City</option>
                                                        <?php
                                                        $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                        $fieldID     = $smFieldPrefix.'ID';
                                                        $fieldName   = $smFieldPrefix.'Name';
                                                        $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                        $fieldStatus = $smFieldPrefix.'Status';
                                                        $a = 1;
                                                        $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForSignup=1");
                                                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                            $smFieldName = $erpsmEachTableRow[$fieldName];
                                                            $smFieldID = $erpsmEachTableRow[$fieldID]; ?>
                                                            
                                                    <?php if(!isset($_GET['eid'])) { ?> 
                                                      <?php if(!in_array($smFieldID, $cityseoCityIDCheck) && !isset($_GET['eid'])) { ?>
                                                        <option value="<?php echo $smFieldID; ?>"><?php echo $smFieldName; ?></option>
                                                    <?php } }?>


                                                     <?php if(isset($_GET['eid'])) { ?>  
                                                        <?php if($smFieldID == $cityseoCityIDVal) { ?>
                                                        <option value="<?php echo $smFieldID; ?>" <?php if($cityseoCityIDVal == $smFieldID) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                                        <?php } } ?>


                                                          <?php }  ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Title</label>
                                                    <input type="text" class="form-control" id="cityseoTitle" name="cityseoTitle" value="<?php echo htmlspecialchars($cityseoTitleVal); ?>">
                                                     <input type="hidden" id="cityseoID" name="cityseoID" value="<?php echo htmlspecialchars($cityseoIDVal); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Description</label>
                                                    <input type="text" class="form-control" id="cityseoDescription" name="cityseoDescription" value="<?php echo htmlspecialchars($cityseoDescriptionVal); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Keywords</label>
                                                    <input type="text" class="form-control" id="cityseoKeywords" name="cityseoKeywords" value="<?php echo htmlspecialchars($cityseoKeywordsVal); ?>">
                                                </div>
                                            </div> 
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Robots</label>
                                                    <input type="text" class="form-control" id="cityseoRobots" name="cityseoRobots" value="<?php echo htmlspecialchars($cityseoRobotsVal); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Page Content Type</label>
                                                    <input type="text" class="form-control" id="cityseoType" name="cityseoType" value="<?php echo htmlspecialchars($cityseoTypeVal); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Image URL</label>
                                                    <input type="text" class="form-control" id="cityseoImageURL" name="cityseoImageURL" value="<?php echo htmlspecialchars($cityseoImageURLVal); ?>">
                                                </div>
                                            </div>
                                           <!-- NEW FIELDS: Local Paragraph, Chips, Outbound URL, Outbound Anchor, City FAQ JSON -->

                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Local Paragraph (supports limited HTML like &lt;b&gt;, &lt;br&gt;)</label>
                                                <textarea class="form-control"
                                                          id="cityseoLocalParagraph"
                                                          name="cityseoLocalParagraph"
                                                          rows="4"
                                                          placeholder="Example: We cover <b>Downtown</b>, <b>Westlake</b>..."><?php echo htmlspecialchars($cityseoLocalParagraphVal ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                                <small class="text-muted">Tip: Keep it city-specific. You can use &lt;b&gt;, &lt;strong&gt;, &lt;br&gt;.</small>
                                              </div>
                                            </div>
                                            
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Chips (JSON array preferred OR comma-separated)</label>
                                                <textarea class="form-control"
                                                          id="cityseoChips"
                                                          name="cityseoChips"
                                                          rows="3"
                                                          placeholder='Example JSON: ["Downtown","Tarrytown","Westlake"]  OR  Downtown, Tarrytown, Westlake'><?php echo htmlspecialchars($cityseoChipsVal ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                                <small class="text-muted">These render as clickable-looking chips on the city page.</small>
                                              </div>
                                            </div>
                                            
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Outbound URL (for “Local guide” link)</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="cityseoOutboundURL"
                                                       name="cityseoOutboundURL"
                                                       value="<?php echo htmlspecialchars($cityseoOutboundURLVal ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                       placeholder="https://www.austintexas.org/food-and-drink/">
                                              </div>
                                            </div>
                                            
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Outbound Anchor Text</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="cityseoOutboundAnchor"
                                                       name="cityseoOutboundAnchor"
                                                       value="<?php echo htmlspecialchars($cityseoOutboundAnchorVal ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                       placeholder="Visit Austin – Eat & Drink">
                                                <small class="text-muted">If empty, your frontend can default to “Visit {City} – Eat & Drink”.</small>
                                              </div>
                                            </div>
                                            
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">City FAQ JSON (2–3 location FAQs)</label>
                                                <textarea class="form-control"
                                                          id="cityseoFaqJson"
                                                          name="cityseoFaqJson"
                                                          rows="8"
                                                          placeholder='[
                                              {"q":"Which areas do you serve in Austin?","a":"Downtown, Westlake..."},
                                              {"q":"Do you serve Airbnb in Austin?","a":"Yes, Airbnb bookings are welcome."}
                                            ]'><?php echo htmlspecialchars($cityseoFaqJsonVal ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                                <small class="text-muted">Must be valid JSON. Format: array of objects with keys: <b>q</b>, <b>a</b>.</small>
                                              </div>
                                            </div>
                                            
                                            <!-- City Content HTML -->
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">City Content (HTML) — supports limited tags</label>
                                                <textarea class="form-control"
                                                          id="cityseoContentHtml"
                                                          name="cityseoContentHtml"
                                                          rows="7"
                                                          placeholder="Example: <p>We cover <b>Downtown</b>...</p>"><?php
                                                  echo htmlspecialchars($cityseoContentHtmlVal ?? '', ENT_QUOTES, 'UTF-8');
                                                ?></textarea>
                                                <small class="text-muted">Allowed: p, br, b/strong, i/em, ul/ol/li (keep it clean).</small>
                                              </div>
                                            </div>
                                            
                                            <!-- Bullets JSON -->
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Content Bullets (JSON array of strings)</label>
                                                <textarea class="form-control"
                                                          id="cityseoContentBulletsJson"
                                                          name="cityseoContentBulletsJson"
                                                          rows="5"
                                                          placeholder='["Dinner parties","Meal prep","Airbnb bookings welcome"]'><?php
                                                  echo htmlspecialchars($cityseoContentBulletsJsonVal ?? '', ENT_QUOTES, 'UTF-8');
                                                ?></textarea>
                                                <small class="text-muted">Must be valid JSON array: ["item 1","item 2"]</small>
                                              </div>
                                            </div>
                                            
                                            <!-- Internal Link URL -->
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Internal Link URL</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="cityseoInternalLinkURL"
                                                       name="cityseoInternalLinkURL"
                                                       value="<?php echo htmlspecialchars($cityseoInternalLinkURLVal ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                       placeholder="https://platesfull.com/article/...">
                                              </div>
                                            </div>
                                            
                                            <!-- Internal Link Anchor -->
                                            <div class="col-12">
                                              <div class="col-12 mb-3">
                                                <label class="form-label">Internal Link Anchor Text</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="cityseoInternalLinkAnchor"
                                                       name="cityseoInternalLinkAnchor"
                                                       value="<?php echo htmlspecialchars($cityseoInternalLinkAnchorVal ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                       placeholder="Austin personal chef pricing guide">
                                              </div>
                                            </div>
                                            
                                          <!-- =========================
     PAGE-SPECIFIC CITY SEO
     ========================= -->

                                            <div class="col-12">
                                              <hr class="my-4">
                                              <h5 class="mb-3">Page-Specific SEO & Content (per city)</h5>
                                              <p class="text-muted mb-3">Private Chef, Bachelorette Chef, Airbnb Chef pages.</p>
                                            </div>
                                            
                                            <!-- =========================
                                                 PRIVATE CHEF
                                                 ========================= -->
                                            <div class="col-12">
                                              <div class="card mb-4">
                                                <div class="card-header"><b>Private Chef Page</b></div>
                                                <div class="card-body">
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - Title</label>
                                                      <input type="text" class="form-control" id="cityseoPrivateTitle" name="cityseoPrivateTitle"
                                                             value="<?php echo htmlspecialchars($cityseoPrivateTitleVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - Description</label>
                                                      <input type="text" class="form-control" id="cityseoPrivateDescription" name="cityseoPrivateDescription"
                                                             value="<?php echo htmlspecialchars($cityseoPrivateDescriptionVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - Keywords</label>
                                                      <textarea class="form-control" id="cityseoPrivateKeywords" name="cityseoPrivateKeywords" rows="3"
                                                                placeholder="Comma-separated keywords"><?php
                                                        echo htmlspecialchars($cityseoPrivateKeywordsVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - City Content (HTML allowed: &lt;b&gt;, &lt;br&gt;)</label>
                                                      <textarea class="form-control" id="cityseoPrivateContentHtml" name="cityseoPrivateContentHtml" rows="6"
                                                                placeholder="Example: Serving <b>Downtown</b><br>Lake house dinners..."><?php
                                                        echo htmlspecialchars($cityseoPrivateContentHtmlVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - Content Bullets (JSON array)</label>
                                                      <textarea class="form-control" id="cityseoPrivateContentBulletsJson" name="cityseoPrivateContentBulletsJson" rows="5"
                                                                placeholder='["Grocery shopping included","Chef cooks in your kitchen","Cleanup after"]'><?php
                                                        echo htmlspecialchars($cityseoPrivateContentBulletsJsonVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                      <small class="text-muted">Must be valid JSON array of strings.</small>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - Internal Link URL</label>
                                                      <input type="text" class="form-control" id="cityseoPrivateInternalLinkURL" name="cityseoPrivateInternalLinkURL"
                                                             value="<?php echo htmlspecialchars($cityseoPrivateInternalLinkURLVal ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                             placeholder="https://platesfull.com/article/...">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Private Chef - Internal Link Anchor</label>
                                                      <input type="text" class="form-control" id="cityseoPrivateInternalLinkAnchor" name="cityseoPrivateInternalLinkAnchor"
                                                             value="<?php echo htmlspecialchars($cityseoPrivateInternalLinkAnchorVal ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                             placeholder="Read our private chef pricing guide">
                                                    </div>
                                                  </div>
                                            
                                                </div>
                                              </div>
                                            </div>
                                            
                                            <!-- =========================
                                                 BACHELORETTE CHEF
                                                 ========================= -->
                                            <div class="col-12">
                                              <div class="card mb-4">
                                                <div class="card-header"><b>Bachelorette Chef Page</b></div>
                                                <div class="card-body">
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - Title</label>
                                                      <input type="text" class="form-control" id="cityseoBacheloretteTitle" name="cityseoBacheloretteTitle"
                                                             value="<?php echo htmlspecialchars($cityseoBacheloretteTitleVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - Description</label>
                                                      <input type="text" class="form-control" id="cityseoBacheloretteDescription" name="cityseoBacheloretteDescription"
                                                             value="<?php echo htmlspecialchars($cityseoBacheloretteDescriptionVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - Keywords</label>
                                                      <textarea class="form-control" id="cityseoBacheloretteKeywords" name="cityseoBacheloretteKeywords" rows="3"
                                                                placeholder="Comma-separated keywords"><?php
                                                        echo htmlspecialchars($cityseoBacheloretteKeywordsVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - City Content (HTML allowed: &lt;b&gt;, &lt;br&gt;)</label>
                                                      <textarea class="form-control" id="cityseoBacheloretteContentHtml" name="cityseoBacheloretteContentHtml" rows="6"><?php
                                                        echo htmlspecialchars($cityseoBacheloretteContentHtmlVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - Content Bullets (JSON array)</label>
                                                      <textarea class="form-control" id="cityseoBacheloretteContentBulletsJson" name="cityseoBacheloretteContentBulletsJson" rows="5"
                                                                placeholder='["Brunch & dinner menus","Cocktail-friendly courses","Cleanup after"]'><?php
                                                        echo htmlspecialchars($cityseoBacheloretteContentBulletsJsonVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                      <small class="text-muted">Must be valid JSON array of strings.</small>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - Internal Link URL</label>
                                                      <input type="text" class="form-control" id="cityseoBacheloretteInternalLinkURL" name="cityseoBacheloretteInternalLinkURL"
                                                             value="<?php echo htmlspecialchars($cityseoBacheloretteInternalLinkURLVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Bachelorette - Internal Link Anchor</label>
                                                      <input type="text" class="form-control" id="cityseoBacheloretteInternalLinkAnchor" name="cityseoBacheloretteInternalLinkAnchor"
                                                             value="<?php echo htmlspecialchars($cityseoBacheloretteInternalLinkAnchorVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                </div>
                                              </div>
                                            </div>
                                            
                                            <!-- =========================
                                                 AIRBNB CHEF
                                                 ========================= -->
                                            <div class="col-12">
                                              <div class="card mb-4">
                                                <div class="card-header"><b>Airbnb Chef Page</b></div>
                                                <div class="card-body">
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - Title</label>
                                                      <input type="text" class="form-control" id="cityseoAirbnbTitle" name="cityseoAirbnbTitle"
                                                             value="<?php echo htmlspecialchars($cityseoAirbnbTitleVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - Description</label>
                                                      <input type="text" class="form-control" id="cityseoAirbnbDescription" name="cityseoAirbnbDescription"
                                                             value="<?php echo htmlspecialchars($cityseoAirbnbDescriptionVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - Keywords</label>
                                                      <textarea class="form-control" id="cityseoAirbnbKeywords" name="cityseoAirbnbKeywords" rows="3"><?php
                                                        echo htmlspecialchars($cityseoAirbnbKeywordsVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - City Content (HTML allowed: &lt;b&gt;, &lt;br&gt;)</label>
                                                      <textarea class="form-control" id="cityseoAirbnbContentHtml" name="cityseoAirbnbContentHtml" rows="6"><?php
                                                        echo htmlspecialchars($cityseoAirbnbContentHtmlVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - Content Bullets (JSON array)</label>
                                                      <textarea class="form-control" id="cityseoAirbnbContentBulletsJson" name="cityseoAirbnbContentBulletsJson" rows="5"
                                                                placeholder='["Chef comes to your Airbnb","Groceries included","Kitchen cleanup after"]'><?php
                                                        echo htmlspecialchars($cityseoAirbnbContentBulletsJsonVal ?? '', ENT_QUOTES, 'UTF-8');
                                                      ?></textarea>
                                                      <small class="text-muted">Must be valid JSON array of strings.</small>
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - Internal Link URL</label>
                                                      <input type="text" class="form-control" id="cityseoAirbnbInternalLinkURL" name="cityseoAirbnbInternalLinkURL"
                                                             value="<?php echo htmlspecialchars($cityseoAirbnbInternalLinkURLVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                  <div class="col-12">
                                                    <div class="col-12 mb-3">
                                                      <label class="form-label">Airbnb - Internal Link Anchor</label>
                                                      <input type="text" class="form-control" id="cityseoAirbnbInternalLinkAnchor" name="cityseoAirbnbInternalLinkAnchor"
                                                             value="<?php echo htmlspecialchars($cityseoAirbnbInternalLinkAnchorVal ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                    </div>
                                                  </div>
                                            
                                                </div>
                                              </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 d-flex justify-content-end">
                                            <button type="reset" class="btn btn-label-secondary me-2">Reset</button>
                                            <button type="submit" id="submit" name="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                        </form>
                                    </div>
                                </div> 
                            </div>
                            
                            <div class="col-lg-6" pf-sticky-side>
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-3">Cities - Applied</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="card-datatable table-responsive">
                                            <table id="chef-signup-tbl" class="datatables-order table table-striped border-top">
                                                <thead>
                                                    <tr>
                                                        <th class="text-nowrap">S.No</th>
                                                        <th>Actions</th>
                                                        <th class="text-nowrap">City Name</th>
                                                        <th class="text-nowrap">Title</th>
                                                        <th class="text-nowrap">Modified On</th>
                                                        <!-- <th class="text-nowrap">Status</th> -->
                                                    </tr>
                                                </thead>
                                               
                                                <tbody>
                                                <?php
                                                $i = 1;
                                                $seoSql = $mysqli->query("SELECT * FROM website_city_seo WHERE cityseoFlag=1 ORDER BY cityseoID DESC");
                                                $seoSqlCount = mysqli_num_rows($seoSql);
                                                if($seoSqlCount > 0) {
                                                    while($seoRow = mysqli_fetch_array($seoSql)){
                                                        $cityseoID     = $seoRow['cityseoID'];
                                                        $cityseoCityID = $seoRow['cityseoCityID'];
                                                        $cityName      = '';
                                                        $cityResult    = $mysqli->query("SELECT * FROM sm_city WHERE cityID=$cityseoCityID");
                                                        $cityRow       = mysqli_fetch_array($cityResult);
                                                        $cityName      = $cityRow['cityName'];
                                                
                                                        $cityseoTitle       = $seoRow['cityseoTitle'];
                                                        $cityseoType        = $seoRow['cityseoType'];
                                                        $cityseoActive      = $seoRow['cityseoActive'];
                                                        $cityseoCreatedDate = date('d-M-Y', strtotime($seoRow['cityseoCreatedDate']));
                                                        $cityseoStatus      = $seoRow['cityseoStatus'];
                                                        $cityseoImageURL    = $seoRow['cityseoImageURL'] ?: 'no-image.png'; 
                                                        $cityseoLocalParagraph      = $seoRow['cityseoLocalParagraph'];
                                                        $cityseoChips      = $seoRow['cityseoChips'];
                                                        $cityseoOutboundURL      = $seoRow['cityseoOutboundURL'];
                                                        $cityseoOutboundAnchor      = $seoRow['cityseoOutboundAnchor'];
                                                        $cityseoFaqJson      = $seoRow['cityseoFaqJson'];
                                                        

                                                        
                                                        $activeBadge = ($cityseoStatus == 1) ? '<span class="badge bg-label-primary me-1">Active</span>' : '';
                                                        $inactiveBadge = ($cityseoStatus == 0) ? '<span class="badge bg-label-danger me-1">Inactive</span>' : '';
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $i; ?></td>
                                                                 <td><a href="adm-manage-cities-seo.php?eid=<?php echo $cityseoID; ?>"><i class="ti ti-pencil me-1"></i> <small>Edit</small></a></td>
                                                                <td><?php echo htmlspecialchars($cityName); ?></td>
                                                                <td><?php echo htmlspecialchars($cityseoTitle); ?></td>
                                                                <td><?php echo $cityseoCreatedDate; ?></td>
                                                                <!-- <td><small><span class="badge bg-label-primary me-1">Applied</span><span class="badge bg-label-danger me-1">Not Applied</span></small></td>  -->
                                                            </tr>
                                                            <?php $i++; } }  ?>
                                                    </tbody>


                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>

                <!-- Footer -->
                <?php include('include-footer.php'); ?>
                <!---->
                </div>

            </main>
            <!---->
        </div>
    </div>

    <?php include('include-scripts.php'); ?>
    
    <!-- Page JS -->
    <script src="../js/app-ecommerce-order-list.js"></script>
    <script src="../js/dashboard.js"></script>
    <!---->

</body>
</html>
