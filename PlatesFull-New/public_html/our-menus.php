<?php
include('include-config.php');
 
$chefIDSearch = array(); $chefIDSearchDate = array(); $idishIDSearch = $chefIDAll = array();
$chefSearchCount = 0; $idishSearchCount = 0; $pincodeSqlCount = 0; $chefResultIDIN = '';  $idishResultID = $pincodeSearchSql = '';
$cuisinesSearchName = ''; $cuisineIDSearchQuery = ''; $idishSearchSql = ''; $chefNameSearchSql = ''; $idishResultIDIN = '';

// searh keyword combinations starts
function generateCombinations($words, $size) {
    $combinations = [];
    $totalWords = count($words);
    $limit = 1 << $totalWords; // 2^n combinations
    
    for ($i = 0; $i < $limit; $i++) {
        $combo = [];
        for ($j = 0; $j < $totalWords; $j++) {
            if ($i & (1 << $j)) {
                $combo[] = $words[$j];
            }
        }
        if (count($combo) == $size) {
            $combinations[] = $combo; 
        }
    }
    return $combinations;
}
// searh keyword combinations ends



// popup submit search start
if(isset($_POST['searchsubmitpopup'])){  

    if(!isset($_SESSION['searchmenu'])){
        $_SESSION['searchmenu']['cuisine']       = '';
        $_SESSION['searchmenu']['cuisine_name']  = '';
        $_SESSION['searchmenu']['category']      = '';
        $_SESSION['searchmenu']['category_name'] = '';
        $_SESSION['searchmenu']['city']          = '';
        $_SESSION['searchmenu']['city_name']     = '';
        $_SESSION['searchmenu']['pincode']       = '';
        $_SESSION['searchmenu']['pincode_name']  = '';
        $_SESSION['searchmenu']['budgetfrom']    = '';
        $_SESSION['searchmenu']['budgetto']      = '';
        $_SESSION['searchmenu']['searchkeyword'] = '';
    }

    if(isset($_POST['popuplocation']) && $_POST['popuplocation'] > 0){
        $reqEventLocation = $_POST['popuplocation'];
        $pincodeSql       = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
        $pincodeRow       = mysqli_fetch_array($pincodeSql); 
        $chefpincodeName  = $pincodeRow['postalcodeName'];
        $_SESSION['searchmenu']['pincode']      = $reqEventLocation;
        $_SESSION['searchmenu']['pincode_name'] = $chefpincodeName;
    }
    if(!isset($_POST['popuplocation']) || trim($_POST['popuplocation']) == '' || trim($_POST['popuplocation']) == 0) {
        $_SESSION['searchmenu']['pincode']      = '';
        $_SESSION['searchmenu']['pincode_name'] = '';
    }
   
    if(isset($_POST['popupdishcategory']) && $_POST['popupdishcategory'] > 0){
      $menuOption = trim($_POST['popupdishcategory']);
      $_SESSION['searchmenu']['category'] =  trim($_POST['popupdishcategory']);
      if($menuOption == 1999) { $_SESSION['searchmenu']['category_name'] =  'Party Menus'; }
      if($menuOption == 16)   { $_SESSION['searchmenu']['category_name'] =  'Meal Prep Options'; }
    }
    if(!isset($_POST['popupdishcategory']) || $_POST['popupdishcategory'] == '' || $_POST['popupdishcategory'] == 0) {
       $_SESSION['searchmenu']['category'] = ''; 
       $_SESSION['searchmenu']['category_name'] = '';
    }
    // echo "<pre>"; print_r($_POST); print_r($_SESSION); exit;
   // header('location: '.$pgl_our_menus); exit;
}
// popup submitsearch ends

// our top menus start
if(isset($_POST['ourtopmenusSearch'])){
    $cuisineIDSearch    = $_POST['ourtopmenusSearch']; 
    $cuisinesNameSql    = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID=$cuisineIDSearch");
    $cuisinesNameRow    = mysqli_fetch_array($cuisinesNameSql);
    $cuisinesSearchName = $cuisinesNameRow['cuisinesName'];
    if($cuisineIDSearch != 999){
      $_SESSION['searchmenu']['cuisine']       = $cuisineIDSearch;
      $_SESSION['searchmenu']['cuisine_name']  =  $cuisinesSearchName;
      $_SESSION['searchmenu']['category']      =  1999;
      $_SESSION['searchmenu']['category_name'] =  'Party Menus';
    }
    if($cuisineIDSearch == 999){
     $_SESSION['searchmenu']['cuisine']       = '';
     $_SESSION['searchmenu']['cuisine_name']  =  '';
     $_SESSION['searchmenu']['category']      =  '';
     $_SESSION['searchmenu']['category_name'] =  '';
    }
}
// our top menus end


if(!isset($_SESSION['searchmenu']) || (isset($_GET['clear']) && $_GET['clear'] == 'all')){
    $_SESSION['searchmenu']['cuisine']       = '';
    $_SESSION['searchmenu']['cuisine_name']  = '';
    $_SESSION['searchmenu']['category']      = '';
    $_SESSION['searchmenu']['category_name'] = '';
    $_SESSION['searchmenu']['city']          = '';
    $_SESSION['searchmenu']['city_name']     = '';
    $_SESSION['searchmenu']['pincode']       = '';
    $_SESSION['searchmenu']['pincode_name']  = '';
    $_SESSION['searchmenu']['budgetfrom']    = '';
    $_SESSION['searchmenu']['budgetto']      = '';
    $_SESSION['searchmenu']['searchkeyword'] = '';
    header('location: '.$pgl_our_menus); exit;
}

if(isset($_GET['clear'])){
    $clear = $_GET['clear'];
    if($clear == 'cuisine') { $_SESSION['searchmenu']['cuisine'] = ''; $_SESSION['searchmenu']['cuisine_name'] = ''; }
    if($clear == 'category') { $_SESSION['searchmenu']['category'] = ''; $_SESSION['searchmenu']['category_name'] = ''; }
    if($clear == 'city') { $_SESSION['searchmenu']['city'] = $_SESSION['searchmenu']['city_name'] = ''; }
    if($clear == 'pincode') { $_SESSION['searchmenu']['pincode'] = $_SESSION['searchmenu']['pincode_name'] = ''; }
    if($clear == 'budget') { $_SESSION['searchmenu']['budgetfrom'] = $_SESSION['searchmenu']['budgetto'] = ''; }
    if($clear == 'keyword') { $_SESSION['searchmenu']['searchkeyword'] = ''; } 
    header('location: '.$pgl_our_menus); exit;
} 


// dish name search start
if(isset($_POST['dishSearchKeyword'])){  
    $dishSearch = trim($_POST['dishSearchKeyword']);
    $_SESSION['searchmenu']['searchkeyword'] = $_POST['dishSearchKeyword']; //$dishSearch; 
    // print_r($_SESSION['searchmenu']); exit;
    // header('location : '.$pgl_our_menus); exit;
}
// dish name search ends


// cusine search start
if(isset($_POST['cuisineSearch'])){
    $cuisineIDSearch    = $_POST['cuisineSearch']; 
    $cuisinesNameSql    = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID=$cuisineIDSearch");
    $cuisinesNameRow    = mysqli_fetch_array($cuisinesNameSql);
    $cuisinesSearchName = $cuisinesNameRow['cuisinesName'];
    if($cuisineIDSearch != 999){
     $_SESSION['searchmenu']['cuisine'] = $cuisineIDSearch;
     $_SESSION['searchmenu']['cuisine_name'] =  $cuisinesSearchName;
    }
    if($cuisineIDSearch == 999){
     $_SESSION['searchmenu']['cuisine'] = '';
     $_SESSION['searchmenu']['cuisine_name'] =  '';
    }
}
// cusine search ends



// dish category search start
if(isset($_POST['dishcategorySearch'])){
    $dishcategoryIDSearch   = $_POST['dishcategorySearch']; 
    $dishcategoryNameSql    = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID=$dishcategoryIDSearch");
    $dishcategoryNameRow    = mysqli_fetch_array($dishcategoryNameSql);
    $dishcategorySearchName = $dishcategoryNameRow['dishcategoryName']; 
    if($dishcategoryIDSearch != 999 && $dishcategoryIDSearch != 1999 && $dishcategoryIDSearch != 2999){
      $_SESSION['searchmenu']['category'] =  $dishcategoryIDSearch;
      $_SESSION['searchmenu']['category_name'] =  $dishcategorySearchName;
    }
    if($dishcategoryIDSearch == 999){
      $_SESSION['searchmenu']['category'] =  '';
      $_SESSION['searchmenu']['category_name'] =  '';
    }
    if($dishcategoryIDSearch == 1999){
      $_SESSION['searchmenu']['category'] =  1999;
      $_SESSION['searchmenu']['category_name'] =  'Party Menus';
    }
    if($dishcategoryIDSearch == 2999){
      $_SESSION['searchmenu']['category'] =  2999;
      $_SESSION['searchmenu']['category_name'] =  'Individual Dishes';
    }
}
// dish category search ends



// city postalcode budget filter starts
if(isset($_POST['formsearchSubmit'])){
  // echo "<pre>"; print_r($_POST);  exit;
    $reqEventLocation = $_POST['reqEventLocation'];
    $pincodeSql       = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeID='$reqEventLocation'");
    $pincodeRow       = mysqli_fetch_array($pincodeSql); 
    $chefpincodeName  = $pincodeRow['postalcodeName'];
    if($reqEventLocation != '') {
        $_SESSION['searchmenu']['pincode']      = $reqEventLocation;
        $_SESSION['searchmenu']['pincode_name'] = $chefpincodeName;
    }
    if($reqEventLocation == '') {
        $_SESSION['searchmenu']['pincode']      = '';
        $_SESSION['searchmenu']['pincode_name'] = '';
    }

    $chefCity     = $_POST['chefCity'];
    $citySql      = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCity'");
    $cityRow      = mysqli_fetch_array($citySql); 
    $chefcityName = $cityRow['cityName']; 
    if($chefCity != '') {
        $_SESSION['searchmenu']['city']         = $chefCity;
        $_SESSION['searchmenu']['city_name']    = $chefcityName;
    }
    if($chefCity == '') {
        $_SESSION['searchmenu']['city']         = '';
        $_SESSION['searchmenu']['city_name']    = '';
    }

    $budgetRangeArr   = array();
    if(isset($_POST['budgetRange'])) {
          $budgetRangeArr = explode(";", $_POST['budgetRange']);
          $budgetFrom     = $budgetRangeArr[0];
          $budgetTo       = $budgetRangeArr[1];
          if($budgetTo > 0) {
              $_SESSION['searchmenu']['budgetfrom'] = $budgetFrom;
              $_SESSION['searchmenu']['budgetto']   = $budgetTo; 
          }
          if($budgetTo == 0 || $budgetTo == '') {
              $_SESSION['searchmenu']['budgetfrom'] = '';
              $_SESSION['searchmenu']['budgetto']   = ''; 
          }
    }
}
// city postalcode budget filter starts


// echo "<pre>"; 
// print_r($_SESSION['searchmenu']); 


// get chef ID = city pincode - get chef ID
if( ($_SESSION['searchmenu']['city'] != '') || ($_SESSION['searchmenu']['pincode'] != '') || ($_SESSION['searchmenu']['budgetfrom'] != '') || ($_SESSION['searchmenu']['budgetto'] != '') ){

    $chefIDSearch = $chefIDSearchSM = $chefIDSearchPM = array();
  
    $searchmenuCity       = $_SESSION['searchmenu']['city'];
    $searchmenuPincode    = $_SESSION['searchmenu']['pincode'];

     // city chef start
    if( ($searchmenuCity > 0 && $searchmenuPincode == '') ) { 
        $citySearchSql = '(chefCityServed LIKE'."'%". '"' .$searchmenuCity. '"' ."%') AND";
        $chefSearchSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $citySearchSql chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1 AND chefInterestedIn='Chef'");
        $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
        if($chefSearchCount > 0) { 
            while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
                $chefIDSearch[]  = trim($chefSearchRow['chefID']);
             }
            $chefIDForSM = $chefIDSearch;
            $chefIDForPM = $chefIDSearch;
        }
        if($chefSearchCount == 0) { 
            $chefIDForSM = array(0 => -1);
            $chefIDForPM = array(0 => -1);
        }
     }
      // city chef ends


    // pincode chef start
    if( ($searchmenuCity > 0 && $searchmenuPincode > 0) || ($searchmenuCity == '' && $searchmenuPincode > 0) ) { 
        $pincodeSearchSql = '(chefPincodeServed LIKE'."'%". '"' .$searchmenuPincode. '"' ."%') AND";
        $chefSearchSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $pincodeSearchSql chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1 AND chefInterestedIn='Chef'");
        $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
        if($chefSearchCount > 0) { 
            while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
                $chefIDSearch[]  = trim($chefSearchRow['chefID']);
             }
            $chefIDForSM = $chefIDSearch;
            $chefIDForPM = $chefIDSearch;
        }
        if($chefSearchCount == 0) { 
            $chefIDForSM = array(0 => -1);
            $chefIDForPM = array(0 => -1);
        }
        
     }
      // pincode chef ends


     // budget chef starts
    $budgetfrom = $_SESSION['searchmenu']['budgetfrom'];
    $budgetto   = $_SESSION['searchmenu']['budgetto'];

    if($budgetto > 0) { 

        $budgetSearchSql =  "  (chefMinimumSpend BETWEEN '".$budgetfrom."' AND '".$budgetto."') AND ";
        $chefSearchSql = $mysqli->query("SELECT * FROM ppl_chef WHERE $budgetSearchSql chefRegisterDone=1 AND chefActive='Active' AND chefShowInWeb='Yes' AND chefFlag=1 AND chefInterestedIn='Chef'");
        $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
        if($chefSearchCount > 0) { 
            while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
                $chefIDSearchSM[]  = trim($chefSearchRow['chefID']);
             }
            $chefIDForSM = $chefIDSearchSM;
        }
        if($chefSearchCount == 0) { 
            $chefIDForSM = array(0 => -1);
        }


        $chefSearchSql = $mysqli->query("SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE (pm.partymenuMinimumSpend BETWEEN $budgetfrom AND $budgetto) AND pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'");
        $chefSearchCount    = mysqli_num_rows($chefSearchSql); 
        if($chefSearchCount > 0) { 
            while($chefSearchRow = mysqli_fetch_array($chefSearchSql)) {
                $chefIDSearchPM[]  = trim($chefSearchRow['chefID']);
                $partymenuIDSearchBudget[]  = trim($chefSearchRow['partymenuID']);
             }
             //$chefIDForPM = $chefIDSearchPM;
        }
        if($chefSearchCount == 0) { 
            //$chefIDForPM = array(0 => -1);
            $partymenuIDSearchBudget = array(0 => -1);
        }

    }
     // budget chef end    


    if( ($searchmenuCity > 0 || $searchmenuPincode > 0) && ($budgetto > 0) ) { 
         $chefIDForSM = array_intersect($chefIDSearch, $chefIDSearchSM);
         //$chefIDForPM = array_intersect($chefIDSearch, $chefIDSearchPM);

         if(count($chefIDForSM) == 0) { $chefIDForSM = array(0 => -1); }
        // if(count($chefIDForPM) == 0) { $chefIDForPM = array(0 => -1); }
    }

    $chefIDForSM = array_unique($chefIDForSM);
    // $chefIDForPM = array_unique($chefIDForPM);
    
}
// get chef ID = city pincode budget


// cuisine starts
if(isset($_SESSION['searchmenu']['cuisine'])){
    $cuisineIDSearch = $_SESSION['searchmenu']['cuisine'];
    if($cuisineIDSearch != 999 && $cuisineIDSearch != '') {
        $idishSearchSql = $mysqli->query("SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE id.idishCuisine=$cuisineIDSearch AND id.idishActive = 'Active' AND id.idishStatus = 1 AND id.idishFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'");
        $idishSearchCount    = mysqli_num_rows($idishSearchSql); 
        if($idishSearchCount > 0) { 
            while($idishSearchRow = mysqli_fetch_array($idishSearchSql)) {
              $idishIDSearchCuisine[]  = trim($idishSearchRow['idishID']);
            }
        }
        if($idishSearchCount == 0) { $idishIDSearchCuisine = array(0 => -1); }

        $pmotherSql = $mysqli->query("SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE pm.partymenuCuisine=$cuisineIDSearch AND pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'");
        $pmSqlCount = mysqli_num_rows($pmotherSql);
        if($pmSqlCount > 0) {
            while($pmotherRow = mysqli_fetch_array($pmotherSql)) {
              $partymenuIDSearchCuisine[] = trim($pmotherRow['partymenuID']);
            }
        }
         if($pmSqlCount == 0) { $partymenuIDSearchCuisine = array(0 => -1); }
    }
}
// cuisine ends


// category start
if(isset($_SESSION['searchmenu']['category'])){
    $dishcategoryIDSearch = $_SESSION['searchmenu']['category'];
    if($dishcategoryIDSearch != 999 && $dishcategoryIDSearch != 1999 && $dishcategoryIDSearch != '') {

        $idishSearchSql = $mysqli->query("SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE id.idishDishCategory=$dishcategoryIDSearch AND  id.idishActive = 'Active' AND id.idishStatus = 1 AND id.idishFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'");

         if($dishcategoryIDSearch === 2999) {
             $idishSearchSql = $mysqli->query("SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE id.idishActive = 'Active' AND id.idishStatus = 1 AND id.idishFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'");
        }

        $idishSearchCount    = mysqli_num_rows($idishSearchSql); 
        if($idishSearchCount > 0) { 
            while($idishSearchRow = mysqli_fetch_array($idishSearchSql)) {
                $idishIDSearchCategory[]  = trim($idishSearchRow['idishID']);
             }
        }
        if($idishSearchCount == 0) { $idishIDSearchCategory = array(0 => -1); }
        $partymenuIDSearchCategory = array(0 => -1); 
    }
    if($dishcategoryIDSearch == 1999) {
         $pmotherSql = $mysqli->query("SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'");
         $pmSqlCount = mysqli_num_rows($pmotherSql);
        if($pmSqlCount > 0) {
            while($pmotherRow = mysqli_fetch_array($pmotherSql)) {
              $partymenuIDSearchCategory[] = trim($pmotherRow['partymenuID']);
            }
        }
        if($pmSqlCount == 0) { $partymenuIDSearchCategory = array(0 => -1); }
        if($dishcategoryIDSearch == 1999) { $idishIDSearchCategory = array(0 => -1); }
    }
}
// category ends


// dish name search start
if($_SESSION['searchmenu']['searchkeyword'] != ''){ 
    $dishSearch = trim($_SESSION['searchmenu']['searchkeyword']);
    $searchTerm = $dishSearch; //'Mix Vegetable pulav curry'; 
    $words      = explode(" ", $dishSearch); 
    $wordCount  = count($words); 

    for ($i = $wordCount; $i >= 1; $i--) {
        $combinationSet = generateCombinations($words, $i); //  print_r($combinationSet);
    }

        $sql = "(";
        $sql .= "SELECT id.idishID AS dishID, id.chefID, id.idishName AS dishName, 'individual_dish' AS source FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE id.idishName = '$searchTerm' AND id.idishActive = 'Active' AND id.idishFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive='Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";
        $sql .= ") 
        UNION 
        (";
        $sql .=  "SELECT pmd.partymenuID AS dishID, pmd.chefID, pmd.pmdishName AS dishName, 'party_menu_dish' AS source FROM party_menu_dish pmd JOIN party_menu pm ON pmd.partymenuID = pm.partymenuID JOIN party_menu_course pmc ON pmd.pmcourseID = pmc.pmcourseID JOIN ppl_chef pc ON pmd.chefID = pc.chefID WHERE pmd.pmdishName = '$searchTerm' AND pmd.pmdishActiveStatus = 'Active' AND pmd.pmdishFlag = 1 AND pm.partymenuActiveStatus = 'Active' AND pm.partymenuFlag = 1 AND pmc.pmcourseActiveStatus = 'Active' AND pmc.pmcourseFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";
        $sql .= ")
        ";

    // Generate all possible word combinations dynamically
    for ($i = $wordCount; $i >= 1; $i--) {
        $combinationSet = generateCombinations($words, $i);
        foreach ($combinationSet as $combination) {
            $likeQuery = implode("%' AND id.idishName LIKE '%", $combination);
            // Search in individual_dish
            $sql .= " 
            UNION 
           (SELECT id.idishID AS dishID, id.chefID, id.idishName AS dishName, 'individual_dish' AS source FROM individual_dish id JOIN ppl_chef pc ON id.chefID = pc.chefID WHERE (id.idishName LIKE '%$likeQuery%') AND id.idishActive='Active' AND id.idishFlag=1 AND pc.chefRegisterDone=1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb='Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef')";

            $likeQuery = implode("%' AND pmd.pmdishName LIKE '%", $combination);
            // Search in partymenu
            $sql .= " 
            UNION 
           (SELECT pmd.partymenuID AS dishID, pmd.chefID, pmd.pmdishName AS dishName, 'party_menu_dish' AS source FROM party_menu_dish pmd JOIN party_menu pm ON pmd.partymenuID = pm.partymenuID JOIN party_menu_course pmc ON pmd.pmcourseID = pmc.pmcourseID JOIN ppl_chef pc ON pmd.chefID = pc.chefID WHERE (pmd.pmdishName LIKE '%$likeQuery%') AND pmd.pmdishActiveStatus = 'Active' AND pmd.pmdishFlag = 1 AND pm.partymenuActiveStatus = 'Active' AND pm.partymenuFlag = 1 AND pmc.pmcourseActiveStatus = 'Active' AND pmc.pmcourseFlag = 1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef')";
             $sql .= "
             ";
        }
    }

    $sql .= " ORDER BY 
                (dishName = '$searchTerm') DESC, 
                ";

        for ($i = $wordCount; $i >= 1; $i--) {
            $combinationSet = generateCombinations($words, $i);
            foreach ($combinationSet as $combination) {
                $likeQuery = implode("%' AND dishName LIKE '%", $combination);
                $sql .= "(dishName LIKE '%$likeQuery%') DESC,
                 ";
            }
        }

        $sql = trim($sql);
        $sql = rtrim($sql, ","); // echo $sql;

        $result = $mysqli->query($sql);
         $idishIDSearchKeyword = $partymenuIDSearchKeyword = array();
        while ($row = mysqli_fetch_array($result)) {
            if($row['source'] == 'individual_dish'){
                 $idishIDSearchKeyword[]  = trim($row['dishID']);
            }
            if($row['source'] == 'party_menu_dish'){
                 $partymenuIDSearchKeyword[] = trim($row['dishID']);
            }
        }
        if(count($idishIDSearchKeyword) == 0) { $idishIDSearchKeyword = array(0 => -1); }
        if(count($partymenuIDSearchKeyword) == 0) { $partymenuIDSearchKeyword = array(0 => -1); }

        $idishIDSearchKeyword     = array_unique($idishIDSearchKeyword);
        $idishIDSearchKeyword     = array_values($idishIDSearchKeyword);
        $partymenuIDSearchKeyword = array_unique($partymenuIDSearchKeyword);
        $partymenuIDSearchKeyword = array_values($partymenuIDSearchKeyword);
 
} 
// dish name search ends
// echo "<br><br><br><br><br><br><br><br><pre>"; print_r($_SESSION['searchmenu']);  echo "<br>";

// echo "city-pincode-budget-SM-"; print_r($chefIDForSM); echo "<br>"; 
// echo "city-pincode-budget-PM-"; print_r($chefIDForPM);  echo "<br>";

// echo "Cuisine-SM-"; print_r($idishIDSearchCuisine);  echo "<br>"; 
// echo "cuisine-PM-"; print_r($partymenuIDSearchCuisine); echo "<br>"; 

// echo "category-SM-"; print_r($idishIDSearchCategory); echo "<br>";
// echo "category-PM-"; print_r($partymenuIDSearchCategory);  echo "<br>";

// echo "keyword-SM-"; print_r($idishIDSearchKeyword);  echo "<br>"; 
// echo "keyword-PM-"; print_r($partymenuIDSearchKeyword); echo "<br>";

if($_SESSION['searchmenu']['cuisine'] != '' || $_SESSION['searchmenu']['category'] != '' || $_SESSION['searchmenu']['city'] != '' || $_SESSION['searchmenu']['pincode'] != '' || $_SESSION['searchmenu']['budgetfrom'] != '' || $_SESSION['searchmenu']['budgetto'] != '' || $_SESSION['searchmenu']['searchkeyword'] != '') {

// -------------------- Dish Filters --------------------
$dishFilterArrays = [];
$dishForceEmpty = false;

if (isset($idishIDSearchCuisine)) {
    if ($idishIDSearchCuisine === array(-1)) $dishForceEmpty = true;
    else $dishFilterArrays[] = $idishIDSearchCuisine;
}

if (isset($idishIDSearchCategory)) {
    if ($idishIDSearchCategory === array(-1)) $dishForceEmpty = true;
    else $dishFilterArrays[] = $idishIDSearchCategory;
}

if (isset($idishIDSearchKeyword)) {
    if ($idishIDSearchKeyword === array(-1)) $dishForceEmpty = true;
    else $dishFilterArrays[] = $idishIDSearchKeyword;
}

if ($dishForceEmpty) {
    $finalDishIDs = []; // Force no result
} elseif (!empty($dishFilterArrays)) {
    $finalDishIDs = call_user_func_array('array_intersect', $dishFilterArrays);
} else {
    $finalDishIDs = []; // No filters set
}

// -------------------- Dish SQL --------------------
$idishSearchSql = "SELECT * FROM individual_dish WHERE 1";

if (!empty($finalDishIDs)) {
    $idishSearchSql .= " AND idishID IN (" . implode(',', $finalDishIDs) . ")";
} elseif (!empty($dishFilterArrays) || $dishForceEmpty) {
    $idishSearchSql .= " AND 0";
}
if (isset($chefIDForSM) && $chefIDForSM !== array(-1)) {
    $idishSearchSql .= " AND chefID IN (" . implode(',', $chefIDForSM) . ")";
}
if (isset($chefIDForSM) && $chefIDForSM === array(-1)) {
    $idishSearchSql .= " AND 0";
}


// -------------------- Party Menu Filters --------------------
$pmFilterArrays = [];
$pmForceEmpty = false;

if (isset($partymenuIDSearchCuisine)) {
    if ($partymenuIDSearchCuisine === array(-1)) $pmForceEmpty = true;
    else $pmFilterArrays[] = $partymenuIDSearchCuisine;
}

if (isset($partymenuIDSearchCategory)) {
    if ($partymenuIDSearchCategory === array(-1)) $pmForceEmpty = true;
    else $pmFilterArrays[] = $partymenuIDSearchCategory;
}

if (isset($partymenuIDSearchKeyword)) {
    if ($partymenuIDSearchKeyword === array(-1)) $pmForceEmpty = true;
    else $pmFilterArrays[] = $partymenuIDSearchKeyword;
}

if (isset($partymenuIDSearchBudget)) {
    if ($partymenuIDSearchBudget === array(-1)) $pmForceEmpty = true;
    else $pmFilterArrays[] = $partymenuIDSearchBudget;
}


if ($pmForceEmpty) {
    $finalPMIDs = []; // Force no result
} elseif (!empty($pmFilterArrays)) {
    $finalPMIDs = call_user_func_array('array_intersect', $pmFilterArrays);
} else {
    $finalPMIDs = []; // No filters set
}

// -------------------- Party Menu SQL --------------------
$pmotherSql = "SELECT * FROM party_menu WHERE 1";
if (!empty($finalPMIDs)) {
    $pmotherSql .= " AND partymenuID IN (" . implode(',', $finalPMIDs) . ")";
} elseif (!empty($pmFilterArrays) || $pmForceEmpty) {
    $pmotherSql .= " AND 0";
}

if (isset($chefIDForPM) && $chefIDForPM !== array(-1)) {
    $pmotherSql .= " AND chefID IN (" . implode(',', $chefIDForPM) . ")";
}
if (isset($chefIDForPM) && $chefIDForPM === array(-1)) {
    $pmotherSql .= " AND 0";
}


}

$empty = true;
$array = $_SESSION['searchmenu'];
foreach ($_SESSION['searchmenu'] as $key => $value) {
    if (!empty($value)) {  // Check if the value is not empty
        $empty = false;
        break;
    }
}

if ($empty) {
    // echo 1;
        $idishSearchSql = "SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID=pc.chefID WHERE id.idishActive='Active' AND id.idishFlag=1 AND pc.chefRegisterDone=1 AND pc.chefActive='Active' AND pc.chefShowInWeb='Yes' AND pc.chefFlag=1 AND pc.chefInterestedIn='Chef'";
        $pmotherSql = "SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";
}

if($_SESSION['searchmenu']['cuisine'] == '' && $_SESSION['searchmenu']['category'] == '' && $_SESSION['searchmenu']['city'] == '' && $_SESSION['searchmenu']['pincode'] == '' && $_SESSION['searchmenu']['budgetfrom'] == '' && $_SESSION['searchmenu']['budgetto'] == '' && $_SESSION['searchmenu']['searchkeyword'] == '') {
    $idishSearchSql = "SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID=pc.chefID WHERE id.idishActive='Active' AND id.idishFlag=1 AND pc.chefRegisterDone=1 AND pc.chefActive='Active' AND pc.chefShowInWeb='Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";

    $pmotherSql ="SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";
}

// echo "Dish SQL: " . $idishSearchSql . "\n";
// echo "Party Menu SQL: " . $pmotherSql . "\n";

// $idishSearchSql1 = $idishSearchSql;
// $idishSearchSql2 = $idishSearchSql;
// $pmotherSql1 = $pmotherSql;
// $pmotherSql2 = $pmotherSql;

$dishResult1 = $mysqli->query($idishSearchSql);
$dishResult2 = $mysqli->query($idishSearchSql);

$pmResult1 = $mysqli->query($pmotherSql);
$pmResult2 = $mysqli->query($pmotherSql);

$dishResult = $mysqli->query($idishSearchSql);
$pmResult = $mysqli->query($pmotherSql);

$idishresultCount     = mysqli_num_rows($dishResult);
$partymenuresultCount = mysqli_num_rows($pmResult);
$idishSearchCount     = $idishresultCount+$partymenuresultCount;

if($idishSearchCount == 0){
     $idishSearchSql = "SELECT * FROM individual_dish id JOIN ppl_chef pc ON id.chefID=pc.chefID WHERE id.idishActive='Active' AND id.idishFlag=1 AND pc.chefRegisterDone=1 AND pc.chefActive='Active' AND pc.chefShowInWeb='Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";

    $pmotherSql ="SELECT * FROM party_menu pm JOIN ppl_chef pc ON pm.chefID = pc.chefID WHERE pm.partymenuActiveStatus='Active' AND pm.partymenuFlag=1 AND pc.chefRegisterDone = 1 AND pc.chefActive = 'Active' AND pc.chefShowInWeb = 'Yes' AND pc.chefFlag = 1 AND pc.chefInterestedIn='Chef'";

    $dishResult1 = $mysqli->query($idishSearchSql);
    $dishResult2 = $mysqli->query($idishSearchSql);

    $pmResult1 = $mysqli->query($pmotherSql);
    $pmResult2 = $mysqli->query($pmotherSql);

    $dishResult = $mysqli->query($idishSearchSql);
    $pmResult = $mysqli->query($pmotherSql);

    $idishresultCount     = mysqli_num_rows($dishResult);
    $partymenuresultCount = mysqli_num_rows($pmResult);
    $idishSearchCountsuggestions     = $idishresultCount+$partymenuresultCount;

}

$seoSql             = $mysqli->query("SELECT * FROM website_seo WHERE seoID=3");
$seoRow             =  mysqli_fetch_assoc($seoSql);
$seoTitle           = $seoRow['seoTitle'];  //html_entity_decode($seoTitle);
$seoDescription     = $seoRow['seoDescription'];
$seoKeywords        = $seoRow['seoKeywords'];
$seoRobots          = $seoRow['seoRobots'];
$seoPageContentType = $seoRow['seoPageContentType'];
$seoImageURL        = $seoRow['seoImageURL'];   
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <?php include('include-gtag.php'); ?>
    <meta charset="utf-8"> 
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?php echo $seoTitle; ?></title>
    <link rel="canonical" href="https://platesfull.com<?php echo $_SERVER['REQUEST_URI']; ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="title" content="<?php echo $seoTitle; ?>">
    <meta name="description" content="<?php echo $seoDescription; ?>">
    <meta name="keywords" content="<?php echo $seoKeywords; ?>">
    <meta name="robots" content="<?php echo $seoRobots; ?>">
    <meta property="og:title" content="<?php echo $seoTitle; ?>">
    <meta property="og:site_name" content="Platesfull">
    <meta property="og:url" content="<?php echo $domainName; ?>">
    <meta property="og:description" content="<?php echo $seoDescription; ?>">
    <meta property="og:type" content="<?php echo $seoPageContentType; ?>">
    <meta property="og:image" content="<?php echo $seoImageURL; ?>">
    
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $domainName; ?>/assets/img/logo/favicon.png">
 
    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/slick-theme.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/ion.rangeSlider.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css?v=1.23">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/auto-suggestion.css">
    
    <style>
        .slick-prev { left: -40px; }
        .slick-prev:before { content: "\f060"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        .slick-next:before { content: "\f061"; font-family: "Font Awesome 6 Free"; color: var(--col-secondary); font-weight: bold; font-size: 21px; background: var(--col-primary); padding: 5px; border-radius: 6px; z-index: 99; }
        @media (max-width: 576px) {
            .slick-next { right: 10px; z-index: 99; }
            .slick-prev { left: 2px; z-index: 99; }
        }
    </style>
    
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Platesfull",
  "url": "https://www.platesfull.com/our-menus",
  "headline": "Check out the menus offered by our personal chefs for an elevated in-home dining experience",
  "datePublished": "2025-01-24",
  "dateModified": "2026-02-02",
  "description": "Platesfull offers premium private chef and personal chef services, curated multi-course menus, and personalized dining experiences for homes, events, and small gatherings.",
  "image": "",
  "logo": "",
  "priceRange": "$$",
  "servesCuisine": [
    "American",
    "Continental",
    "Italian",
    "Mediterranean",
    "Asian",
    "Steak Menus",
    "Fusion",
    "Custom Menus"
  ],
  "sameAs": [
    "https://www.instagram.com/the.platesfull",
    "https://www.facebook.com/profile.php?id=61561139441687",
    "https://www.linkedin.com/company/platesfull/"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+1 512 256 0732",
    "contactType": "customer support",
    "areaServed": "United States of America"
  },
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "",
    "addressLocality": "",
    "addressRegion": "",
    "postalCode": "",
    "addressCountry": "US"
  }
}
</script>
</head>
 
<body>
 
    <!--Preloader-->
    <?php include('include-preloader.php'); ?>
    <!---->

    <!-- Scroll Top --> 
    <div class="scroll-top" data-target="html">
        <i class="fas fa-chevron-up"></i>
    </div>
    <!---->

    <!-- Header -->
     <?php include('include-header.php'); ?>
    <!---->

    <!-- Main -->
    <main class="main">

        <!-- Section Chef List -->
        <section class="section-filter">
            <div class="container">
                <div class="filter-btns">
                    <button class="filter-icon" style="min-width: 32px;" onclick="toggleFilter()"><i class="fas fa-filter"></i></button>
                    <button type="button" class="btn btn-dark" onclick="toggleFilter()"><i class="fas fa-map-marker-alt"></i>City</button>
                    <button type="button" class="btn btn-dark" onclick="toggleFilter()"><i class="fas fa-map-marker-alt"></i>Postcode</button>
                    <button type="button" class="btn btn-dark" onclick="toggleFilter()"><i class="fas fa-wallet"></i>Budget</button>
                    
                    <!-- Search by dish name Form -->
                    <!-- <form name="searchByDishName" id="searchByDishName" action="<?php echo $pgl_our_menus; ?>" method="POST"> -->
                         <form name="searchByDishName" id="searchByDishName" action="" method="POST">
                        <div class="input-box">
                            <i class="fas fa-search" title="click to search" onclick="sbdnFrmSubmit()"></i>
                            <input class="input" type="text" name="dishSearchKeyword" placeholder="Search Dish.." value="">
                        </div>
                    </form>
                    
                    <!-- Search by name Form -->
                   <!--  <form name="searchByName" id="searchByName" action="<?php echo $pgl_our_chefs; ?>" method="POST">
                        <div class="input-box">
                            <i class="fas fa-search" title="click to search" onclick="sbnFrmSubmit()"></i>
                            <input class="input" type="text" name="cgSearch" placeholder="Search Chef or Cook Genie . . ." value="">
                        </div>
                    </form> -->
                </div>
                <!-- Advanced Filter Form -->
                <!-- <form name="advFilter" action="<?php echo $pgl_our_menus; ?>" method="POST"> -->
                 <form name="advFilter" action="our-menus.php" method="POST">   
                <div class="filter-dialog">
                    <div class="filter-dialog-header">
                        <h5>Filter</h5>
                        <i class="fas fa-times" onclick="toggleFilter()"></i>
                    </div>
                    <div class="filter-dialog-content">
                        <div class="filter-item filter-item2 active">
                            <div class="filter-item-tab" onclick="toggleFilterItem('.filter-item2')">
                                <p>Event Location</p>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="filter-item-content">
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <select type="text" class="input form-field" id="chefCity" name="chefCity" style="appearance: none; -webkit-appearance: none; -moz-appearance: none;">
                                     <option value="">Select City</option>
                                         <?php
                                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                                $fieldID     = $smFieldPrefix.'ID';
                                                $fieldName   = $smFieldPrefix.'Name';
                                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                                $fieldStatus = $smFieldPrefix.'Status';
                                                $a = 1;
                                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForBooking=1");
                                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                                    $smFieldName = $erpsmEachTableRow[$fieldName];
                                                    $smFieldID = $erpsmEachTableRow[$fieldID];?>  
                                            <option value="<?php echo $smFieldID; ?>" <?php if($_SESSION['searchmenu']['city'] == $smFieldID) { echo 'selected'; } ?>><?php echo $smFieldName; ?></option>
                                            <?php } ?>
                                  </select>
                                </div>
                            </div>
                             <div class="filter-item-content mb-3">
                                <div class="input-box">
                                    <i class="fas fa-map-marker-alt"></i> 
                                    
                                    <input type="text" class="input form-field" id="customerPincode" name="customerPincode" placeholder="Enter Postal code" autocomplete="off">
                                    <div id="suggestionsBox" class="suggestions-box"></div>
                                    <!-- Suggestions will be populated here -->
                                    <input type="hidden" id="reqEventLocation" name="reqEventLocation" value="<?php echo $_SESSION['searchmenu']['pincode']; ?>">
                            </div>
                        </div>
                        </div>
                        <div class="filter-item filter-item3 active">
                            <div class="filter-item-tab" onclick="toggleFilterItem('.filter-item3')">
                                <p>Budget Range</p>
                                <i class="fas fa-chevron-down"></i>
                            </div>
                            <div class="filter-item-content">
                                <input type="text" class="js-range-slider" id="js-range-slider" name="budgetRange" min="50" max="250" value="" />
                            </div>
                        </div>
                    </div>
                    <div class="filter-dialog-footer">
                        <button type="reset" class="btn btn-dark">Clear</button>
                        <button type="submit" id="formsearchSubmit" name="formsearchSubmit" class="btn btn-dark">Apply</button>
                    </div>
                </div>
                </form>
            </div>
        </section>
        <!---->

        <!-- Section cusine filter start -->
        <section class="section-category">
            <div class="container">
                <div class="chef-category">
                    <i class="fas fa-chevron-left arrow left-arrow"></i>
                    <ul class="category-list">
                        <li class="list-item <?php if($_SESSION['searchmenu']['cuisine'] == 999 || $_SESSION['searchmenu']['cuisine'] == ''){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("cuisineSearch").value = 999; document.getElementById("searchByCuisines").submit();'>All</li>
                        <?php
                        $smDBName = 'sm_cuisines'; $smFieldPrefix = 'cuisines';
                        $fieldID  = $smFieldPrefix.'ID';
                        $fieldName = $smFieldPrefix.'Name';
                        $fieldFlag = $smFieldPrefix.'Flag'; 
                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1");
                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                        $smFieldName = $erpsmEachTableRow[$fieldName];
                        $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                        <li class="list-item <?php if($_SESSION['searchmenu']['cuisine'] == $smFieldID){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("cuisineSearch").value = <?php echo $smFieldID; ?>; document.getElementById("searchByCuisines").submit();'><?php echo $smFieldName; ?></li><?php } ?>
                    </ul>
                    <i class="fas fa-chevron-right arrow right-arrow active"></i>
                </div>
                <!-- Search by cuisine Form -->
                <form name="searchByCuisines" id="searchByCuisines" action="" method="POST">
                    <input type="hidden" name="cuisineSearch" id="cuisineSearch" value="999">
                </form>
            </div>
        </section>
         <!-- Section cusine filter ends -->
        
        <!-- Section Dish Category -->
        <section class="section-category">
            <div class="container">
                <div class="chef-category">
                    <i class="fas fa-chevron-left arrow left-arrow-city"></i>
                    <ul class="city-category-list">
                         <li class="city-list-item <?php if($_SESSION['searchmenu']['category'] == 999 || $_SESSION['searchmenu']['category'] == ''){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("dishcategorySearch").value = 999; document.getElementById("searchByDishCategory").submit();'>All</li>

                         <li class="city-list-item <?php if($_SESSION['searchmenu']['category'] == 1999){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("dishcategorySearch").value = 1999; document.getElementById("searchByDishCategory").submit();'>Party  Menus</li>

                         <!-- <li class="city-list-item <?php if($_SESSION['searchmenu']['category'] == 2999){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("dishcategorySearch").value = 2999; document.getElementById("searchByDishCategory").submit();'>Individual Dishes</li> -->

                         <?php
                        $smDBName = 'sm_dish_category'; $smFieldPrefix = 'dishcategory';
                        $fieldID  = $smFieldPrefix.'ID';
                        $fieldName = $smFieldPrefix.'Name';
                        $fieldFlag = $smFieldPrefix.'Flag'; 
                        $a = 1; $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBName WHERE $fieldFlag=1 AND dishcategoryID != 15");
                        while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                        $smFieldName = $erpsmEachTableRow[$fieldName];
                        $smFieldID = $erpsmEachTableRow[$fieldID]; ?>  
                        <li class="city-list-item <?php if($_SESSION['searchmenu']['category'] == $smFieldID){ echo 'checked'; } ?>" onclick='javacript: document.getElementById("dishcategorySearch").value = <?php echo $smFieldID; ?>; document.getElementById("searchByDishCategory").submit();'><?php echo $smFieldName; ?></li><?php } ?>
                    </ul>
                    <i class="fas fa-chevron-right arrow right-arrow-city active"></i>
                </div>
                <!-- Search by dish category -->
                <form name="searchByDishCategory" id="searchByDishCategory" action="" method="POST">
                    <input type="hidden" name="dishcategorySearch" id="dishcategorySearch" value="999">
                </form>
            </div>
        </section>
        <!---->

       <?php if($_SESSION['searchmenu']['cuisine'] != '' || $_SESSION['searchmenu']['category'] != '' || $_SESSION['searchmenu']['city'] != '' || $_SESSION['searchmenu']['pincode'] != '' || $_SESSION['searchmenu']['budgetfrom'] != '' || $_SESSION['searchmenu']['budgetto'] != '' || $_SESSION['searchmenu']['searchkeyword'] != '') { ?>

        <p class="alert fs-6 text-dark text-center">Total 
            <!-- <b><?php //echo $idishresultCount; echo '+'.$partymenuresultCount.'='; ?></b> -->
             <b><?php echo $idishSearchCount; ?></b> 
            dishes found for
        <!-- Result texts section starts -->
    

        <?php if(isset($_SESSION['searchmenu']['city']) && ($_SESSION['searchmenu']['city'] != '')) { $clearall = 1; ?>
        (<b><?php echo $_SESSION['searchmenu']['city_name']; ?></b> 
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=city';"><i class="fas fa-trash"></i></span>) 
        <?php } ?>

         <?php if(isset($_SESSION['searchmenu']['pincode']) && ($_SESSION['searchmenu']['pincode'] != '')) { $clearall += 1; ?>
        (<b><?php echo $_SESSION['searchmenu']['pincode_name']; ?></b> 
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=pincode';"><i class="fas fa-trash"></i></span>)
        <?php } ?>

        <?php if(isset($_SESSION['searchmenu']['budgetfrom']) && ($_SESSION['searchmenu']['budgetfrom'] != '')) { $clearall += 1; ?>
        (<b><?php echo '$'.$_SESSION['searchmenu']['budgetfrom'].' to $'.$_SESSION['searchmenu']['budgetto']; ?></b> 
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=budget';"><i class="fas fa-trash"></i></span>)
        <?php } ?>

        <?php if(isset($_SESSION['searchmenu']['searchkeyword']) && ($_SESSION['searchmenu']['searchkeyword'] != '')) { $clearall += 1; ?>
        (<b><?php echo $_SESSION['searchmenu']['searchkeyword']; ?></b> 
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=keyword';"><i class="fas fa-trash"></i></span>)
        <?php } ?>

        <?php if(isset($_SESSION['searchmenu']['cuisine']) && ($_SESSION['searchmenu']['cuisine'] != '')) { $clearall += 1; ?>
        (<b><?php echo $_SESSION['searchmenu']['cuisine_name']; ?></b> 
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=cuisine';"><i class="fas fa-trash"></i></span>)
        <?php } ?>

        <?php if(isset($_SESSION['searchmenu']['category']) && ($_SESSION['searchmenu']['category'] != '')) { $clearall += 1; ?>
        (<b><?php echo $_SESSION['searchmenu']['category_name']; ?></b> 
        <span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=category';"><i class="fas fa-trash"></i></span>)
        <?php } ?>

        <?php if($clearall > 1) { ?>
        (<span style="font-size: 14px; cursor: pointer;" onclick="location.href = 'our-menus.php?clear=all';"><u>Clear All Filters</u> <i class="fas fa-trash"></i></span>)
        <?php } ?>

        </p>
        <?php } ?>

       <?php if(!empty($_POST) && $idishSearchCount == 0) { ?>
        <p class="alert fs-6 text-dark text-center my-2">Suggestions you may be interested</p>
        <?php } ?> 
        <!-- Result texts section ends -->


        <!-- Section Chef List -->
       <section class="section-chef-list">
            <div class="container">
                <div class="chef-cards">
                    <div class="row row-cols-4 g-4">

                        <!-- show in larger device -->


            <!-- partymenu in larger device -->
                 <?php 
                          //  if($partymenuresultCount > 0) {
                                while($pmotherRow              = mysqli_fetch_array($pmResult)) {
                                $partymenuID                = trim($pmotherRow['partymenuID']);
                                $partymenuUniqueID          = trim($pmotherRow['partymenuUniqueID']);
                                $partymenuName              = trim($pmotherRow['partymenuName']);
                                $partymenuMinimumSpend      = (int) $pmotherRow['partymenuMinimumSpend'];
                                $partymenuPerPersonStarting = trim($pmotherRow['partymenuPerPersonStarting']);
                                $partymenuDetails           = trim($pmotherRow['partymenuDetails']);
                                $partymenuImagesVal         = json_decode($pmotherRow['partymenuImages'], TRUE);
                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                $pmIDArr[]                  = $partymenuID; 
                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                               

                                $partymenuDuration = trim($pmotherRow['partymenuDuration']);
                                $partymenuDietaryAttributes = $pmotherRow['partymenuDietaryAttributes'];

                                $dietaryattributesNameAll = '';
                                if($partymenuDietaryAttributes != "") {
                                    $partymenuDietaryAttributesArr = json_decode($partymenuDietaryAttributes, TRUE);
                                    $dietaryattributesName = $dietaryattributesIcon = array();
                                    foreach($partymenuDietaryAttributesArr as $partymenuDietaryAttributesArrVal) {
                                        $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$partymenuDietaryAttributesArrVal'");
                                        $daRow = mysqli_fetch_array($daSql); 
                                        $dietaryattributesIcon1 = $daRow['dietaryattributesIcon'];
                                        $dietIconPath = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                        $dietaryattributesName1 = $daRow['dietaryattributesName'];
                                        $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';
                                        
                                        if($dietaryattributesIcon1 != '') {
                                            $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 50px; height: 50px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">';
                                        }
                                    } 
                                    $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                    $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                                }


                                    $chefID              = $pmotherRow['chefID'];
                                    $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                    $chefRow             = mysqli_fetch_array($chefSql);
                                    $chefUniqueID        = $chefRow['chefUniqueID'];
                                    $chefUsername        = $chefRow['chefUsername'];
                                    $chefFirstName       = $chefRow['chefFirstName'];
                                    $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
                                    $chefLastName        = trim($chefRow['chefLastName']); 
                                    $chefLastNameUrl     = str_replace(' ', '-', strtolower($chefLastName)); 
                                    $chefLastNameUrl     = clean($chefLastNameUrl);
                                    $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                    $chefProfilePhoto    = $chefProfilePhotoArr[1];
                                    
                                    $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
                                    
                                    $chefCityServed  = $chefRow['chefCityServed'];
                                    $cityNameAll = '';
                                    $firstFive = '';
                                    $cityList = '';
                                    if($chefCityServed != "") {
                                        $chefCityServedArr = json_decode($chefCityServed, TRUE);
                                        $cityName = array();
                                        foreach($chefCityServedArr as $chefCityServedArrVal) {
                                            $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                            $cityRow = mysqli_fetch_array($citySql); 
                                            $cityName[] = $cityRow['cityName'];
                                        } 
                                        $cityNameAll = implode(", ", $cityName);
                                         $firstFive = array_slice($cityName, 0, 5);    // take first 5
				                                    $cityList = implode(', ', $firstFive);
				                                    if (count($cityName) > 5) {
				                                        $cityList .= " & more...";
                                                                            }
                                    }

                                     $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;

                            ?>
                        <div class="col d-none d-lg-block"> 
                            <div class="chef-card" style="height: 650px;">
                                <div class="chef-card-cover" style="position: relative;" data-bs-toggle="modal" data-bs-target="#menuModalpm<?php echo $partymenuID; ?>">
                                    <img loading="lazy" style="height: 300px; cursor: pointer;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                </div>
                                <!--<a class="chef-card-content ps-1" href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank">-->
                                <a class="chef-card-content ps-1" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#menuModalpm<?php echo $partymenuID; ?>">
                                    <div class="chef-card-img w-100">
                                        <img class="img-thumbnail" loading="lazy" style="position: absolute; bottom: 80%; width: 4rem; height: 4rem; right: 4%;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                                        <p class="fw-light text-end me-2" style="font-size: small;"><?php echo $chefLastName; ?></p>
                                    </div>
                                </a>
                                <div class="chef-card-text w-100 p-3 pt-0 mb-3" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#menuModalpm<?php echo $partymenuID; ?>">
                                    <p class="fw-semibold" style="height: 3.25rem;"><?php echo $partymenuName; ?></p>
                                    <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Price Package :</b> Starts at $<?php echo $partymenuPerPersonStarting; ?> per person</p>
                                    <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Min. Order :</b> $<?php echo $partymenuMinimumSpend; ?>+</p>
                                    <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-map-marker-alt"></i> <b>Locations Supported :</b> <?php echo $cityList; ?></p>
                                </div>
                                <p style="float: right;" class="me-3 mb-3">
                                    <a target="_blank" href="<?php echo $pmPageBooking; ?>" style="font-size: smaller; width: fit-content; height: var(--36px);" class="btn btn-dark">Book Chef</a>
                                </p>
                            </div>
                            
                            <div class="modal fade" id="menuModalpm<?php echo $partymenuID; ?>" tabindex="-1" aria-labelledby="menuModalLabel11" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="container-fluid mb-5" style="text-align: center;">
                                                <div class="row">
                                                    <h5 class="text-center"><?php echo $partymenuName; ?></h5>
                                                    <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank"><p class="text-decoration-underline text-center mb-3">by <?php echo $chefLastName; ?></p></a>
                                                    <div class="col-md-6">
                                                        <img class="img-thumbnail w-100 h-100" loading="lazy" style="border-radius: unset;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h5 class="text-start mb-3">Dietary attributes</h5>
                                                        <ul style="list-style: inside;" class="text-start fs-6 mb-4">
                                                            <?php if($dietaryattributesNameAll != '') { 
                                                                    echo $dietaryattributesIconAll; //echo $dietaryattributesNameAll; 
                                                                } 
                                                                    else { echo 'Not Available'; } ?>
                                                        </ul>

                                                        <h5 class="text-start mb-3">Menu Details</h5>
                                                        <div>
                                            <?php
                                            $i=1;
                                            $pmcSql = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseFlag=1 AND partymenuUniqueID='$partymenuUniqueID' AND pmcourseActiveStatus='Active' ORDER BY pmcourseID ASC");
                                            while ($pmcRow = mysqli_fetch_assoc($pmcSql)) {
                                                $pmcourseID           = $pmcRow['pmcourseID'];
                                                $pmcourseUniqueID     = $pmcRow['pmcourseUniqueID'];
                                                $pmcourseName         = $pmcRow['pmcourseName'];
                                                $pmcourseDetails      = $pmcRow['pmcourseDetails'];
                                                $pmcourseType         = $pmcRow['pmcourseType'];
                                                $pmcourseMaxDishPick  = $pmcRow['pmcourseMaxDishPick'];
                                                $pmcourseActiveStatus = $pmcRow['pmcourseActiveStatus'];
                                            ?>
                                            <h5><?php echo $pmcourseName; ?></h5>
                                            <ul class="ps-5 mb-3" style="list-style: square;">
                                            <?php
                                            $pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishFlag=1 AND partymenuUniqueID='$partymenuUniqueID' AND pmcourseID='$pmcourseID' AND pmdishActiveStatus='Active' ORDER BY pmdishID ASC");
                                            while ($pmdRow = mysqli_fetch_assoc($pmdSql)) {
                                                 $pmdishName         = $pmdRow['pmdishName'];
                                                 $pmdishCost         = $pmdRow['pmdishCost'];
                                            ?>
                                            <li><?php echo $pmdishName; ?></li>
                                            <?php } ?>
                                            </ul>
                                            <hr>
                                            <?php $i++; }  ?>
                                        </div>
                                        <!-- menu details -->
                                                        
                                                        <a class="btn btn-dark" target="_blank" href="<?php echo $pmPageBooking; ?>" style="font-size: smaller;">Book Chef</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } //} ?>
                        <!-- party menu in larger device -->

                        <!-- set menu in larger device-->
            <?php 

           // if($idishresultCount > 0) {
                            while($idishRow = mysqli_fetch_assoc($dishResult)) {
                            $idishIDVal             = trim($idishRow['idishID']);
                            $idishNameVal           = trim($idishRow['idishName']);
                            
                            $idishTypeVal           = trim($idishRow['idishType']);
                            $idishServingDetailsVal = trim($idishRow['idishServingDetails']);
                            $idishPriceVal          =  trim($idishRow['idishPrice']);
                            $idishMinQtyVal         = trim($idishRow['idishMinQty']);
                            $idishMaxQtyVal         = trim($idishRow['idishMaxQty']);
                            
                            $idishMenuDetailsVal    = trim($idishRow['idishMenuDetails']);
                            $idishImageVal          = trim($idishRow['idishImage']); 
                            
                            $idishDishCategoryVal = trim($idishRow['idishDishCategory']);
                            $dishecategorySql     = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID='$idishDishCategoryVal' AND dishcategoryFlag=1");
                            $dishecategoryRow     = mysqli_fetch_array($dishecategorySql); 
                            $dishcategoryName     = $dishecategoryRow['dishcategoryName'];
                            
                            $idishMinimumSpendVal      = trim($idishRow['idishMinimumSpend']);
                            
                            $idishCuisineVal = trim($idishRow['idishCuisine']);
                            $dishesSql     = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$idishCuisineVal' AND cuisinesFlag=1");
                            $dishesRow     = mysqli_fetch_array($dishesSql); 
                            $cuisinesName = $dishesRow['cuisinesName'];
                            
                            $idishDurationVal          = trim($idishRow['idishDuration']);
                            
                            $idishDietaryAttributes = $idishRow['idishDietaryAttributes'];
                            $dietaryattributesNameAll = '';
                            if($idishDietaryAttributes != "") {
                                $idishDietaryAttributesArr = json_decode($idishDietaryAttributes, TRUE);
                                $dietaryattributesName = $dietaryattributesIcon = array();
                                foreach($idishDietaryAttributesArr as $idishDietaryAttributesArrVal) {
                                    $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$idishDietaryAttributesArrVal'");
                                    $daRow = mysqli_fetch_array($daSql); 
                                    $dietaryattributesIcon1 = $daRow['dietaryattributesIcon'];
                                    $dietIconPath = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                    $dietaryattributesName1 = $daRow['dietaryattributesName'];
                                    $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';
                                    
                                    if($dietaryattributesIcon1 != '') {
                                        $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 50px; height: 50px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">';
                                    }
                                } 
                                $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                            }
                            
                            $idishBestPractices     = $idishRow['idishBestPractices'];
                            $bestpracticeNameAll = '';
                            if($idishBestPractices != "") {
                                $idishBestPracticesArr = json_decode($idishBestPractices, TRUE);
                                $bestpracticeName = array();
                                foreach($idishBestPracticesArr as $idishBestPracticesArrVal) {
                                    $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$idishBestPracticesArrVal'");
                                    $bpRow = mysqli_fetch_array($bpSql); 
                                    $bestpracticeName[] = $bpRow['bestpracticeName'];
                                } 
                                $bestpracticeNameAll = implode("<br>",$bestpracticeName);
                            }
                            
                            $idishActive               = trim($idishRow['idishActive']); 
                            
                            $chefID              = $idishRow['chefID'];
                            $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                            $chefRow             = mysqli_fetch_array($chefSql);
                            $chefUniqueID        = $chefRow['chefUniqueID'];
                            $chefUsername        = $chefRow['chefUsername'];
                            $chefFirstName       = $chefRow['chefFirstName'];
                            $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
                            $chefLastName        = trim($chefRow['chefLastName']); 
                            $chefLastNameUrl     = str_replace(' ', '-', strtolower($chefLastName)); 
                            $chefLastNameUrl     = clean($chefLastNameUrl);
                            $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                            $chefProfilePhoto    = $chefProfilePhotoArr[1];
                            
                            $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
                            
                            $chefCityServed  = $chefRow['chefCityServed'];
                            $cityNameAll = '';
                            $firstFive = '';
                                $cityList = '';
                            if($chefCityServed != "") {
                                $chefCityServedArr = json_decode($chefCityServed, TRUE);
                                $cityName = array();
                                foreach($chefCityServedArr as $chefCityServedArrVal) {
                                    $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                    $cityRow = mysqli_fetch_array($citySql); 
                                    $cityName[] = $cityRow['cityName'];
                                } 
                                $cityNameAll = implode(", ", $cityName);
                                 $firstFive = array_slice($cityName, 0, 5);    // take first 5
				                                    $cityList = implode(', ', $firstFive);
				                                    if (count($cityName) > 5) {
				                                        $cityList .= " & more...";
                                                                            }
                            }
                            
                        ?>
                        <div class="col d-none d-lg-block"> 
                            <div class="chef-card" style="height: 650px;">
                                <div class="chef-card-cover" style="position: relative;" data-bs-toggle="modal" data-bs-target="#menuModal<?php echo $idishIDVal; ?>">
                                    <img loading="lazy" style="height: 300px; cursor: pointer;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                </div>
                                <!--<a class="chef-card-content ps-1" href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank">-->
                                <a class="chef-card-content ps-1" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#menuModal<?php echo $idishIDVal; ?>">
                                    <div class="chef-card-img w-100">
                                        <img class="img-thumbnail" loading="lazy" style="position: absolute; bottom: 80%; width: 4rem; height: 4rem; right: 4%;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                                        <p class="fw-light text-end me-2" style="font-size: small;"><?php echo $chefLastName; ?></p>
                                    </div>
                                </a>
                                <div class="chef-card-text w-100 p-3 pt-0 mb-3" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#menuModal<?php echo $idishIDVal; ?>">
                                    <p class="fw-semibold" style="height: 3.25rem;"><?php echo $idishNameVal; ?></p>
                                    <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Price Package :</b> Starts at $<?php echo $idishPriceVal; ?></p>
                                    <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Min. Order :</b> $<?php echo $chefMinimumSpend; ?>+</p>
                                    <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-map-marker-alt"></i> <b>Locations Supported :</b> <?php echo $cityList; ?></p>
                                </div>
                                <p style="float: right;" class="me-3 mb-3">
                                    <a target="_blank" href="<?php echo $pgl_chef_idish; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller; width: fit-content; height: var(--36px);" class="btn btn-dark">Book Chef</a>
                                </p>
                            </div>
                            
                            <div class="modal fade" id="menuModal<?php echo $idishIDVal; ?>" tabindex="-1" aria-labelledby="menuModalLabel11" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="container-fluid mb-5" style="text-align: center;">
                                                <div class="row">
                                                    <h5 class="text-center"><?php echo $idishNameVal; ?></h5>
                                                    <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank"><p class="text-decoration-underline text-center mb-3">by <?php echo $chefLastName; ?></p></a>
                                                    <div class="col-md-6">
                                                        <img class="img-thumbnail w-100 h-100" loading="lazy" style="border-radius: unset;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h5 class="text-start mb-3">Dietary attributes</h5>
                                                        <ul style="list-style: inside;" class="text-start fs-6 mb-4">
                                                            <?php if($dietaryattributesNameAll != '') { 
                                                                    echo $dietaryattributesIconAll; //echo $dietaryattributesNameAll; 
                                                                } 
                                                                    else { echo 'Not Available'; } ?>
                                                        </ul>
                                                        <h5 class="text-start mb-3">Menu Details</h5>
                                                        <p class="text-start mb-3"><?php echo $idishMenuDetailsVal; ?></p>
                                                        <a class="btn btn-dark" target="_blank" href="<?php echo $pgl_chef_idish; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller;">Book Chef</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } //} ?>
                    <!-- set menu in large device -->
                    </div>



                    <!-- show only in mobile party menu-->
                    <div class="d-block d-lg-none">
                        <div class="ssmenus">

              <?php 
                           // if($partymenuresultCount > 0) {
                                while($pmotherRow              = mysqli_fetch_array($pmResult1)) {
                                $partymenuID                = trim($pmotherRow['partymenuID']);
                                $partymenuUniqueID          = trim($pmotherRow['partymenuUniqueID']);
                                $partymenuName              = trim($pmotherRow['partymenuName']);
                                $partymenuMinimumSpend      = (int) $pmotherRow['partymenuMinimumSpend'];
                                $partymenuPerPersonStarting = trim($pmotherRow['partymenuPerPersonStarting']);
                                $partymenuDetails           = trim($pmotherRow['partymenuDetails']);
                                $partymenuImagesVal         = json_decode($pmotherRow['partymenuImages'], TRUE);
                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                $pmIDArr[]                  = $partymenuID; 
                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                               

                                $partymenuDuration = trim($pmotherRow['partymenuDuration']);
                                $partymenuDietaryAttributes = $pmotherRow['partymenuDietaryAttributes'];

                                $dietaryattributesNameAll = '';
                                if($partymenuDietaryAttributes != "") {
                                    $partymenuDietaryAttributesArr = json_decode($partymenuDietaryAttributes, TRUE);
                                    $dietaryattributesName = $dietaryattributesIcon = array();
                                    foreach($partymenuDietaryAttributesArr as $partymenuDietaryAttributesArrVal) {
                                        $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$partymenuDietaryAttributesArrVal'");
                                        $daRow = mysqli_fetch_array($daSql); 
                                        $dietaryattributesIcon1 = $daRow['dietaryattributesIcon'];
                                        $dietIconPath = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                        $dietaryattributesName1 = $daRow['dietaryattributesName'];
                                        $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';
                                        
                                        if($dietaryattributesIcon1 != '') {
                                            $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 50px; height: 50px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">';
                                        }
                                    } 
                                    $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                    $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                                }


                                    $chefID              = $pmotherRow['chefID'];
                                    $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                    $chefRow             = mysqli_fetch_array($chefSql);
                                    $chefUniqueID        = $chefRow['chefUniqueID'];
                                    $chefUsername        = $chefRow['chefUsername'];
                                    $chefFirstName       = $chefRow['chefFirstName'];
                                    $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
                                    $chefLastName        = trim($chefRow['chefLastName']); 
                                    $chefLastNameUrl     = str_replace(' ', '-', strtolower($chefLastName)); 
                                    $chefLastNameUrl     = clean($chefLastNameUrl);
                                    $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                    $chefProfilePhoto    = $chefProfilePhotoArr[1];
                                    
                                    $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
                                    
                                    $chefCityServed  = $chefRow['chefCityServed'];
                                    $cityNameAll = '';
                                    $firstFive = '';
                                $cityList = '';
                                    if($chefCityServed != "") {
                                        $chefCityServedArr = json_decode($chefCityServed, TRUE);
                                        $cityName = array();
                                        foreach($chefCityServedArr as $chefCityServedArrVal) {
                                            $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                            $cityRow = mysqli_fetch_array($citySql); 
                                            $cityName[] = $cityRow['cityName'];
                                        } 
                                        $cityNameAll = implode(", ", $cityName);
                                        $firstFive = array_slice($cityName, 0, 5);    // take first 5
				                                    $cityList = implode(', ', $firstFive);
				                                    if (count($cityName) > 5) {
				                                        $cityList .= " & more...";
                                                                            }
                                    }

                                     $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                            ?>
                            <div class="p-1"> 
                                <div class="chef-card" style="height: 650px;">
                                    <div class="chef-card-cover" style="position: relative;" data-bs-toggle="modal" data-bs-target="#mobMenuModalpm<?php echo $partymenuID; ?>">
                                        <img loading="lazy" style="height: 300px; cursor: pointer;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                    </div>
                                    <!--<a class="chef-card-content ps-1" href="<?php echo $pgl_chef_weekly_slot; ?>/set-menu/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank">-->
                                    <a class="chef-card-content ps-1 pb-0" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#mobMenuModalpm<?php echo $partymenuID; ?>">
                                        <div class="chef-card-img">
                                            <img class="img-thumbnail" loading="lazy" style="position: absolute; bottom: 90%; width: 4rem; height: 4rem; right: 5%;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                                        </div>
                                        <div class="chef-card-text w-100 mb-3">
                                            <p class="fw-light text-end me-2" style="font-size: small;"><?php echo $chefLastName; ?></p>
                                            <p class="fw-semibold" style="height: 3.25rem;"><?php echo $partymenuName; ?></p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Price Package :</b> Starts at $<?php echo $partymenuPerPersonStarting; ?> per person</p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Min. Order :</b> $<?php echo $partymenuMinimumSpend; ?>+</p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-map-marker-alt"></i> <b>Locations Supported :</b> <?php echo $cityList; ?></p>
                                        </div>
                                    </a>
                                    <p style="float: right;">
                                        <a target="_blank" href="<?php echo $pmPageBooking; ?>" style="font-size: smaller; width: fit-content; height: var(--36px);" class="btn btn-dark me-2">Book Chef</a>
                                    </p>
                                </div>
                            </div>
                            <?php  } //}  ?>



                    <?php  //if($idishresultCount > 0) { 
                                while($idishRow1 = mysqli_fetch_array($dishResult1)) {
                                $idishIDVal             = trim($idishRow1['idishID']);
                                $idishNameVal           = trim($idishRow1['idishName']);
                                
                                $idishTypeVal           = trim($idishRow1['idishType']);
                                $idishServingDetailsVal = trim($idishRow1['idishServingDetails']);
                                $idishPriceVal          =  trim($idishRow1['idishPrice']);
                                $idishMinQtyVal         = trim($idishRow1['idishMinQty']);
                                $idishMaxQtyVal         = trim($idishRow1['idishMaxQty']);
                                
                                $idishMenuDetailsVal    = trim($idishRow1['idishMenuDetails']);
                                $idishImageVal          = trim($idishRow1['idishImage']); 
                                
                                $idishDishCategoryVal = trim($idishRow1['idishDishCategory']);
                                $dishecategorySql     = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID='$idishDishCategoryVal' AND dishcategoryFlag=1");
                                $dishecategoryRow     = mysqli_fetch_array($dishecategorySql); 
                                $dishcategoryName     = $dishecategoryRow['dishcategoryName'];
                                
                                $idishMinimumSpendVal      = trim($idishRow1['idishMinimumSpend']);
                                
                                $idishCuisineVal = trim($idishRow1['idishCuisine']);
                                $dishesSql     = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$idishCuisineVal' AND cuisinesFlag=1");
                                $dishesRow     = mysqli_fetch_array($dishesSql); 
                                $cuisinesName = $dishesRow['cuisinesName'];
                                
                                $idishDurationVal          = trim($idishRow1['idishDuration']);
                                
                                $idishDietaryAttributes = $idishRow1['idishDietaryAttributes'];
                                $dietaryattributesNameAll = '';
                                if($idishDietaryAttributes != "") {
                                    $idishDietaryAttributesArr = json_decode($idishDietaryAttributes, TRUE);
                                    $dietaryattributesName = $dietaryattributesIcon = array();
                                    foreach($idishDietaryAttributesArr as $idishDietaryAttributesArrVal) {
                                        $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$idishDietaryAttributesArrVal'");
                                        $daRow = mysqli_fetch_array($daSql); 
                                        $dietaryattributesIcon1 = $daRow['dietaryattributesIcon'];
                                        $dietIconPath = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                        $dietaryattributesName1 = $daRow['dietaryattributesName'];
                                        $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';
                                        
                                        if($dietaryattributesIcon1 != '') {
                                        $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 50px; height: 50px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">';
                                        }
                                    } 
                                    $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                    $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                                }
                                
                                $idishBestPractices     = $idishRow1['idishBestPractices'];
                                $bestpracticeNameAll = '';
                                if($idishBestPractices != "") {
                                    $idishBestPracticesArr = json_decode($idishBestPractices, TRUE);
                                    $bestpracticeName = array();
                                    foreach($idishBestPracticesArr as $idishBestPracticesArrVal) {
                                        $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$idishBestPracticesArrVal'");
                                        $bpRow = mysqli_fetch_array($bpSql); 
                                        $bestpracticeName[] = $bpRow['bestpracticeName'];
                                    } 
                                    $bestpracticeNameAll = implode("<br>",$bestpracticeName);
                                }
                                
                                $idishActive               = trim($idishRow1['idishActive']); 
                                
                                $chefID              = $idishRow1['chefID'];
                                $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                $chefRow             = mysqli_fetch_array($chefSql);
                                $chefUniqueID        = $chefRow['chefUniqueID'];
                                $chefUsername        = $chefRow['chefUsername'];
                                $chefFirstName       = $chefRow['chefFirstName'];
                                $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
                                $chefLastName        = trim($chefRow['chefLastName']); 
                                $chefLastNameUrl     = str_replace(' ', '-', strtolower($chefLastName)); 
                                $chefLastNameUrl     = clean($chefLastNameUrl);
                                $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                $chefProfilePhoto    = $chefProfilePhotoArr[1];
                                
                                $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
                                
                                $chefCityServed  = $chefRow['chefCityServed'];
                                $cityNameAll = '';
                                 $firstFive = '';
                                $cityList = '';
                                if($chefCityServed != "") {
                                    $chefCityServedArr = json_decode($chefCityServed, TRUE);
                                    $cityName = array();
                                    foreach($chefCityServedArr as $chefCityServedArrVal) {
                                        $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                        $cityRow = mysqli_fetch_array($citySql); 
                                        $cityName[] = $cityRow['cityName'];
                                    } 
                                    $cityNameAll = implode(", ", $cityName);
                                    $firstFive = array_slice($cityName, 0, 5);    // take first 5
				                                    $cityList = implode(', ', $firstFive);
				                                    if (count($cityName) > 5) {
				                                        $cityList .= " & more...";
                                                                            }
                                }
                                
                            ?>
                            <div class="p-1"> 
                                <div class="chef-card" style="height: 650px;">
                                    <div class="chef-card-cover" style="position: relative;" data-bs-toggle="modal" data-bs-target="#mobMenuModal<?php echo $idishIDVal; ?>">
                                        <img loading="lazy" style="height: 300px; cursor: pointer;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                    </div>
                                    <!--<a class="chef-card-content ps-1" href="<?php echo $pgl_chef_weekly_slot; ?>/set-menu/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank">-->
                                    <a class="chef-card-content ps-1 pb-0" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#mobMenuModal<?php echo $idishIDVal; ?>">
                                        <div class="chef-card-img">
                                            <img class="img-thumbnail" loading="lazy" style="position: absolute; bottom: 90%; width: 4rem; height: 4rem; right: 5%;" src="<?php echo $urlChefDocumentsLink; ?>/<?php echo $chefProfilePhoto; ?>">
                                        </div>
                                        <div class="chef-card-text w-100 mb-3">
                                            <p class="fw-light text-end me-2" style="font-size: small;"><?php echo $chefLastName; ?></p>
                                            <p class="fw-semibold" style="height: 3.25rem;"><?php echo $idishNameVal; ?></p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Price Package :</b> Starts at $<?php echo $idishPriceVal; ?></p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-coins"></i> <b>Min. Order :</b> $<?php echo $chefMinimumSpend; ?>+</p>
                                            <p style="font-size: small; line-height: 1.5rem;"><i class="fas fa-map-marker-alt"></i> <b>Locations Supported :</b> <?php echo $cityList; ?></p>
                                        </div>
                                    </a>
                                    <p style="float: right;">
                                        <a target="_blank" href="<?php echo $pgl_chef_idish; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller; width: fit-content; height: var(--36px);" class="btn btn-dark me-2">Book Chef</a>
                                    </p>
                                </div>
                            </div>
                            <?php } //} ?>
                        </div>



                        <!-- div all storing all modals-->
                        <div>
                             <?php
                            
                           // if($partymenuresultCount > 0) {
                                while($pmotherRow              = mysqli_fetch_array($pmResult2)) {
                                $partymenuID                = trim($pmotherRow['partymenuID']);
                                $partymenuUniqueID          = trim($pmotherRow['partymenuUniqueID']);
                                $partymenuName              = trim($pmotherRow['partymenuName']);
                                $partymenuMinimumSpend      = (int) $pmotherRow['partymenuMinimumSpend'];
                                $partymenuPerPersonStarting = trim($pmotherRow['partymenuPerPersonStarting']);
                                $partymenuDetails           = trim($pmotherRow['partymenuDetails']);
                                $partymenuImagesVal         = json_decode($pmotherRow['partymenuImages'], TRUE);
                                $partymenuImageVal1         =  $partymenuImagesVal[1];
                                $pmIDArr[]                  = $partymenuID; 
                                $partymenuNameUrl           = str_replace(' ', '-', strtolower($partymenuName));
                               

                                $partymenuDuration = trim($pmotherRow['partymenuDuration']);
                                $partymenuDietaryAttributes = $pmotherRow['partymenuDietaryAttributes'];

                                $dietaryattributesNameAll = '';
                                if($partymenuDietaryAttributes != "") {
                                    $partymenuDietaryAttributesArr = json_decode($partymenuDietaryAttributes, TRUE);
                                    $dietaryattributesName = $dietaryattributesIcon = array();
                                    foreach($partymenuDietaryAttributesArr as $partymenuDietaryAttributesArrVal) {
                                        $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$partymenuDietaryAttributesArrVal'");
                                        $daRow = mysqli_fetch_array($daSql); 
                                        $dietaryattributesIcon1 = $daRow['dietaryattributesIcon'];
                                        $dietIconPath = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                        $dietaryattributesName1 = $daRow['dietaryattributesName'];
                                        $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';
                                        
                                        if($dietaryattributesIcon1 != '') {
                                            $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 50px; height: 50px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">';
                                        }
                                    } 
                                    $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                    $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                                }


                                    $chefID              = $pmotherRow['chefID'];
                                    $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                    $chefRow             = mysqli_fetch_array($chefSql);
                                    $chefUniqueID        = $chefRow['chefUniqueID'];
                                    $chefUsername        = $chefRow['chefUsername'];
                                    $chefFirstName       = $chefRow['chefFirstName'];
                                    $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
                                    $chefLastName        = trim($chefRow['chefLastName']); 
                                    $chefLastNameUrl     = str_replace(' ', '-', strtolower($chefLastName)); 
                                    $chefLastNameUrl     = clean($chefLastNameUrl);
                                    $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                    $chefProfilePhoto    = $chefProfilePhotoArr[1];
                                    
                                    $chefMinimumSpend  = $chefRow['chefMinimumSpend'];
                                    
                                    $chefCityServed  = $chefRow['chefCityServed'];
                                    $cityNameAll = '';
                                     $firstFive = '';
                                $cityList = '';
                                    if($chefCityServed != "") {
                                        $chefCityServedArr = json_decode($chefCityServed, TRUE);
                                        $cityName = array();
                                        foreach($chefCityServedArr as $chefCityServedArrVal) {
                                            $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                            $cityRow = mysqli_fetch_array($citySql); 
                                            $cityName[] = $cityRow['cityName'];
                                        } 
                                        $cityNameAll = implode(", ", $cityName);
                                        $firstFive = array_slice($cityName, 0, 5);    // take first 5
				                                    $cityList = implode(', ', $firstFive);
				                                    if (count($cityName) > 5) {
				                                        $cityList .= " & more...";
                                                                            }
                                    }

                                     $pmPageBooking              = $pgl_party_menu_booking.'/'.$chefLastNameUrl.'/'.$partymenuNameUrl.'/'.$chefUniqueID.'/'.$partymenuUniqueID;
                            ?>
                            <div class="modal fade" id="mobMenuModalpm<?php echo $partymenuID; ?>" tabindex="-1" aria-labelledby="menuModalLabel1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="container-fluid mb-5" style="text-align: center;">
                                                <div class="row">
                                                    <div class="col-12 mb-3">
                                                        <h5 class="text-start mb-2"><?php echo $partymenuName; ?></h5>
                                                        <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank"><p class="text-end mb-3">by <?php echo $chefLastName; ?></p></a>
                                                        <img class="img-thumbnail" loading="lazy" style="border-radius: unset;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $partymenuImageVal1; ?>">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <h5 class="text-start mb-3">Dietary attributes</h5>
                                                        <ul style="list-style: inside;" class="text-start fs-6 mb-4">
                                                           <?php if($dietaryattributesNameAll != '') { 
                                                                    echo $dietaryattributesIconAll; //echo $dietaryattributesNameAll; 
                                                                } 
                                                                    else { echo 'Not Available'; } ?>
                                                        </ul>

                                              <h5 class="text-start mb-3">Menu Details</h5>
                                                        <div>
                                            <?php
                                            $i=1;
                                            $pmcSql = $mysqli->query("SELECT * FROM party_menu_course WHERE pmcourseFlag=1 AND partymenuUniqueID='$partymenuUniqueID' AND pmcourseActiveStatus='Active' ORDER BY pmcourseID ASC");
                                            while ($pmcRow = mysqli_fetch_assoc($pmcSql)) {
                                                $pmcourseID           = $pmcRow['pmcourseID'];
                                                $pmcourseUniqueID     = $pmcRow['pmcourseUniqueID'];
                                                $pmcourseName         = $pmcRow['pmcourseName'];
                                                $pmcourseDetails      = $pmcRow['pmcourseDetails'];
                                                $pmcourseType         = $pmcRow['pmcourseType'];
                                                $pmcourseMaxDishPick  = $pmcRow['pmcourseMaxDishPick'];
                                                $pmcourseActiveStatus = $pmcRow['pmcourseActiveStatus'];
                                            ?>
                                            <h5><?php echo $pmcourseName; ?></h5>
                                            <ul class="ps-5 mb-3" style="list-style: square;">
                                            <?php
                                            $pmdSql = $mysqli->query("SELECT * FROM party_menu_dish WHERE pmdishFlag=1 AND partymenuUniqueID='$partymenuUniqueID' AND pmcourseID='$pmcourseID' AND pmdishActiveStatus='Active' ORDER BY pmdishID ASC");
                                            while ($pmdRow = mysqli_fetch_assoc($pmdSql)) {
                                                 $pmdishName         = $pmdRow['pmdishName'];
                                                 $pmdishCost         = $pmdRow['pmdishCost'];
                                            ?>
                                            <li><?php echo $pmdishName; ?></li>
                                            <?php } ?>
                                            </ul>
                                            <hr>
                                            <?php $i++; }  ?>
                                        </div>
                                        <!-- menu details -->
                                                        
                                                        <a class="btn btn-dark" target="_blank" href="<?php echo $pmPageBooking; ?>" style="font-size: smaller;">Book Chef</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } //} ?>
                        </div>
                     <!-- show in mobile party menu -->

                        
                        <!-- div all storing all modals-->
                        <div>
                             <?php
                            // if($idishresultCount > 0) {
                                             while($idishRow2 = mysqli_fetch_array($dishResult2)) {
                                                $idishIDVal             = trim($idishRow2['idishID']);
                                                $idishNameVal           = trim($idishRow2['idishName']);

                                                $idishTypeVal           = trim($idishRow2['idishType']);
                                                $idishServingDetailsVal = trim($idishRow2['idishServingDetails']);
                                                $idishPriceVal          =  trim($idishRow2['idishPrice']);
                                                $idishMinQtyVal         = trim($idishRow2['idishMinQty']);
                                                $idishMaxQtyVal         = trim($idishRow2['idishMaxQty']);

                                                $idishMenuDetailsVal    = trim($idishRow2['idishMenuDetails']);
                                                $idishImageVal          = trim($idishRow2['idishImage']); 

                                            $idishDishCategoryVal = trim($idishRow2['idishDishCategory']);
                                            $dishecategorySql     = $mysqli->query("SELECT * FROM sm_dish_category WHERE dishcategoryID='$idishDishCategoryVal' AND dishcategoryFlag=1");
                                            $dishecategoryRow     = mysqli_fetch_array($dishecategorySql); 
                                            $dishcategoryName     = $dishecategoryRow['dishcategoryName'];

                                            $idishMinimumSpendVal      = trim($idishRow2['idishMinimumSpend']);

                                            $idishCuisineVal = trim($idishRow2['idishCuisine']);
                                            $dishesSql     = $mysqli->query("SELECT * FROM sm_cuisines WHERE cuisinesID='$idishCuisineVal' AND cuisinesFlag=1");
                                            $dishesRow     = mysqli_fetch_array($dishesSql); 
                                            $cuisinesName = $dishesRow['cuisinesName'];

                                            $idishDurationVal          = trim($idishRow2['idishDuration']);

                                            $idishDietaryAttributes = $idishRow2['idishDietaryAttributes'];
                                            $dietaryattributesNameAll = '';
                                            if($idishDietaryAttributes != "") {
                                                $idishDietaryAttributesArr = json_decode($idishDietaryAttributes, TRUE);
                                                $dietaryattributesName = $dietaryattributesIcon = array();
                                                foreach($idishDietaryAttributesArr as $idishDietaryAttributesArrVal) {
                                                $daSql = $mysqli->query("SELECT * FROM sm_dietary_attributes WHERE dietaryattributesID='$idishDietaryAttributesArrVal'");
                                                $daRow = mysqli_fetch_array($daSql); 
                                                $dietaryattributesIcon1 = $daRow['dietaryattributesIcon'];
                                                $dietIconPath = $urlDietaryIconsLink.'/'.$dietaryattributesIcon1;
                                                $dietaryattributesName1 = $daRow['dietaryattributesName'];
                                                $dietaryattributesName[] = '<li>'.$daRow['dietaryattributesName'].'</li>';

                                                if($dietaryattributesIcon1 != '') {
                                                $dietaryattributesIcon[] = '<img src="'.$dietIconPath.'" style="width: 50px; height: 50px;" alt="'.$dietaryattributesName1.'" title="'.$dietaryattributesName1.'">'; }
                                                } 
                                                $dietaryattributesNameAll = implode("",$dietaryattributesName);
                                                $dietaryattributesIconAll = implode("",$dietaryattributesIcon);
                                            }

                                            $idishBestPractices     = $idishRow2['idishBestPractices'];
                                            $bestpracticeNameAll = '';
                                            if($idishBestPractices != "") {
                                                $idishBestPracticesArr = json_decode($idishBestPractices, TRUE);
                                                $bestpracticeName = array();
                                                foreach($idishBestPracticesArr as $idishBestPracticesArrVal) {
                                                $bpSql = $mysqli->query("SELECT * FROM sm_best_practices WHERE bestpracticeID='$idishBestPracticesArrVal'");
                                                $bpRow = mysqli_fetch_array($bpSql); 
                                                $bestpracticeName[] = $bpRow['bestpracticeName'];
                                                } 
                                                $bestpracticeNameAll = implode("<br>",$bestpracticeName);
                                            }

                                            $idishActive               = trim($idishRow2['idishActive']); 

                                             $chefID              = $idishRow2['chefID'];
                                             $chefSql             = $mysqli->query("SELECT * FROM ppl_chef WHERE chefID=$chefID");
                                             $chefRow             = mysqli_fetch_array($chefSql);
                                             $chefUniqueID        = $chefRow['chefUniqueID'];
                                             $chefUsername        = $chefRow['chefUsername'];
                                             $chefFirstName       = $chefRow['chefFirstName'];
                                             $chefFirstNameUrl    = str_replace(' ', '-', strtolower($chefFirstName));
                                             $chefLastName        = trim($chefRow['chefLastName']); 
                                             $chefLastNameUrl     = str_replace(' ', '-', strtolower($chefLastName)); 
                                             $chefLastNameUrl     = clean($chefLastNameUrl);
                                             $chefProfilePhotoArr = json_decode($chefRow['chefProfilePhoto'], TRUE);
                                             $chefProfilePhoto    = $chefProfilePhotoArr[1];

                                            $chefMinimumSpend  = $chefRow['chefMinimumSpend'];

                                            $chefCityServed  = $chefRow['chefCityServed'];
                                            $cityNameAll = '';
                                            $firstFive = '';
                                            $cityList = '';
                                            if($chefCityServed != "") {
                                                $chefCityServedArr = json_decode($chefCityServed, TRUE);
                                                $cityName = array();
                                                foreach($chefCityServedArr as $chefCityServedArrVal) {
                                                    $citySql = $mysqli->query("SELECT * FROM sm_city WHERE cityID='$chefCityServedArrVal' AND cityFlag=1");
                                                    $cityRow = mysqli_fetch_array($citySql); 
                                                    $cityName[] = $cityRow['cityName'];
                                                } 
                                                $cityNameAll = implode(", ", $cityName);
                                                $firstFive = array_slice($cityName, 0, 5);    // take first 5
				                                    $cityList = implode(', ', $firstFive);
				                                    if (count($cityName) > 5) {
				                                        $cityList .= " & more...";
                                                                            }
                                            }

                                             ?>
                            <div class="modal fade" id="mobMenuModal<?php echo $idishIDVal; ?>" tabindex="-1" aria-labelledby="menuModalLabel1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="container-fluid mb-5" style="text-align: center;">
                                                <div class="row">
                                                    <div class="col-12 mb-3">
                                                        <h5 class="text-start mb-2"><?php echo $idishNameVal; ?></h5>
                                                        <a href="<?php echo $pgl_chef_profile; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" target="_blank"><p class="text-end mb-3">by <?php echo $chefLastName; ?></p></a>
                                                        <img class="img-thumbnail" loading="lazy" style="border-radius: unset;" src="<?php echo $urlDishImagesLink; ?>/<?php echo $idishImageVal; ?>">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <h5 class="text-start mb-3">Dietary attributes</h5>
                                                        <ul style="list-style: inside;" class="text-start fs-6 mb-4">
                                                           <?php if($dietaryattributesNameAll != '') { 
                                                                    echo $dietaryattributesIconAll; //echo $dietaryattributesNameAll; 
                                                                } 
                                                                    else { echo 'Not Available'; } ?>
                                                        </ul>
                                                        <h5 class="text-start mb-3">Menu Details</h5>
                                                        <p class="text-start mb-3"><?php echo $idishMenuDetailsVal; ?></p>
                                                        <a class="btn btn-dark" target="_blank" href="<?php echo $pgl_chef_idish; ?>/<?php echo $chefLastNameUrl; ?>/<?php echo $chefUniqueID; ?>" style="font-size: smaller;">Book Chef</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } //} ?>
                       
                        </div>
                    </div>
                     <!-- show in mobile party / set  menu -->
                    
                </div>
            </div>
        </section>

    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

    <!-- Script -->
    <script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src="<?php echo $domainName; ?>/js/slick.min.js"></script>
    <script src="<?php echo $domainName; ?>/js/ion.rangeSlider.min.js"></script>
    
    <script>
        // for multi day experience
        $("#flatpickr-date2").flatpickr({
            mode: "multiple",
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(3),
            maxDate: new Date().fp_incr(30)
        });
        
       // for one time experience, uncomment below and comment above block
        $("#flatpickr-date1").flatpickr({
            dateFormat: "Y-m-d",
            minDate: new Date().fp_incr(3),
            maxDate: new Date().fp_incr(30)
        });
        
        function sbdnFrmSubmit() {
            document.getElementById("searchByDishName").submit();
        }
        
        // function sbnFrmSubmit() {
        //     document.getElementById("searchByName").submit();
        // }
    </script>
    <!---->

    <script> 
     $(function(){
        $('#chefCity').on('change', function(){
            var val = $(this).val();
            var sub = $('#reqEventLocation');
    
            $('option', sub).filter(function(){
                if (
                     $(this).attr('data-group') === val 
                  || $(this).attr('data-group') === 'SHOW'
                ) {
                  if ($(this).parent('span').length) {
                    $(this).unwrap();
                  }
                } else {
                  if (!$(this).parent('span').length) {
                    $(this).wrap( "<span>" ).parent().hide();
                  }
                }
            });
    
        }); 
        $('#chefCity').trigger('change');
    });
    </script>
    
    <script>
        // menu
        $(document).ready(function() {
            $('.ssmenus').slick({
              centerMode: true,
              centerPadding: '50px',
              slidesToShow: 1,
              autoplay: true,
              autoplaySpeed: 5000
            });
        });
    </script>
    
<?php if(isset($_SESSION['searchmenu']['budgetto']) && $_SESSION['searchmenu']['budgetto'] > 0) { ?>
    <script>
    $(".js-range-slider").ionRangeSlider({
        skin: "square",
        type: "double",
        min: 0,
        max: 5000,
        from: <?php echo $_SESSION['searchmenu']['budgetfrom']; ?>,
        to: <?php echo $_SESSION['searchmenu']['budgetto']; ?>,
        grid: true
    });
    </script>
<?php } ?>
<?php if(!isset($_SESSION['searchmenu']['budgetto']) || $_SESSION['searchmenu']['budgetto'] == '') { ?>
    <script>
    $(".js-range-slider").ionRangeSlider({
        skin: "square",
        type: "double",
        min: 0,
        max: 5000,
        from: 0,
        to: 0,
        grid: true
    });
    </script>
<?php } ?>

    <script>
        window.onload = function() {
            const chefCity1             = document.getElementById('chefCity');
            const reqEventLocationInput = document.getElementById('customerPincode');
            const suggestionsBox        = document.getElementById('suggestionsBox');
            const hiddenPincodeID       = document.getElementById('reqEventLocation');
            
            // Fetch all postal codes and store them for later use
            const postalCodes = [];
            
            <?php 
            // PHP to fetch all pin codes with cityID data
            $postalcodeSql = $mysqli->query("SELECT * FROM sm_postal_code WHERE postalcodeFlag=1");
            while($postalcodeRow = mysqli_fetch_array($postalcodeSql)) {
                $postalcodeIDVal = $postalcodeRow['postalcodeID'];
                $postalcodeNameVal = $postalcodeRow['postalcodeName'];
                $pccityID = $postalcodeRow['cityID'];
                echo "postalCodes.push({ id: '$postalcodeIDVal', name: '$postalcodeNameVal', cityID: '$pccityID' });";
            }
            ?>
        
            // Function to handle filtering and displaying auto-suggestions
            function filterSuggestions() {
                const searchTerm = reqEventLocationInput.value.toLowerCase();
                const selectedCity = chefCity1.value;
        
                // Clear current suggestions
                suggestionsBox.innerHTML = '';
                suggestionsBox.style.display = 'none';
        
                if (searchTerm === '') return;
        
                // Filter postal codes based on search term and selected city
                const filteredPostalCodes = postalCodes.filter(postalCode => 
                    postalCode.name.toLowerCase().includes(searchTerm) && 
                    (selectedCity === '' || postalCode.cityID === selectedCity)
                );
        
                // Show the suggestions box 
                suggestionsBox.style.display = 'block';

                 if (filteredPostalCodes.length === 0) {
                    const noResult = document.createElement('div');
                    noResult.classList.add('suggestion-item', 'no-result');
                    noResult.textContent = 'No location found';
                    suggestionsBox.appendChild(noResult);
                    // Clear hidden and dataset value
                    hiddenPincodeID.value = '';
                    reqEventLocationInput.value = '';
                    reqEventLocationInput.dataset.value = '';
                    return;
                }
        
                // Populate the suggestions box
                filteredPostalCodes.forEach(postalCode => {
                    const option = document.createElement('div');
                    option.classList.add('suggestion-item');
                    option.textContent = postalCode.name;
                    option.dataset.value = postalCode.id;
                    option.dataset.cityid = postalCode.cityID;
        
                    // When clicked, populate the input field and hide the suggestions box
                    option.addEventListener('click', function() {
                        reqEventLocationInput.value = postalCode.name;
                        reqEventLocationInput.dataset.value = postalCode.id;
                        hiddenPincodeID.value = postalCode.id; // Set the hidden field with pincode ID
                        suggestionsBox.innerHTML = '';
                        suggestionsBox.style.display = 'none';
                    });
        
                    suggestionsBox.appendChild(option);
                });
            }
        
            // Trigger the filter function on input
            reqEventLocationInput.addEventListener('input', filterSuggestions);

            // Reset hidden value on keyup to avoid stale selection
            reqEventLocationInput.addEventListener('keyup', function() {
                hiddenPincodeID.value = '';
                reqEventLocationInput.dataset.value = '';
            });

        
            // Clear suggestions when clicking outside the suggestions box
            document.addEventListener('click', function(event) {
                if (!suggestionsBox.contains(event.target) && event.target !== reqEventLocationInput) {
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                }
            });
        
            // Enable or disable pincode input based on city selection
            chefCity1.addEventListener('change', function() {
                if (chefCity1.value) {
                    reqEventLocationInput.disabled = false; // Enable pincode input
                    reqEventLocationInput.value = ''; // Reset pincode value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden pincode ID field
                } else {
                    reqEventLocationInput.disabled = true; // Disable pincode input
                    reqEventLocationInput.value = ''; // Reset pincode value
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';
                    hiddenPincodeID.value = ''; // Clear the hidden pincode ID field
                }
            });
        
            // Trigger the city change event on page load to initialize state
            chefCity1.dispatchEvent(new Event('change'));


            // Then set preselected pincode AFTER the city change reset
            if (!reqEventLocationInput.value) {
              const preselectedPincode = "<?php echo $_SESSION['searchmenu']['pincode_name']; ?>";
                const matchedPincode = postalCodes.find(pc => pc.name === preselectedPincode);
                if (matchedPincode) {
                    reqEventLocationInput.value = matchedPincode.name;
                    reqEventLocationInput.dataset.value = matchedPincode.id;
                    hiddenPincodeID.value = matchedPincode.id;
                }
            }
            // 

        };
    </script>
    
    <!-- Chat -->
    <?php include('include-chat.php'); ?>
    <!---->
</body>
</html>