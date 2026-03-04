<?php
include('include-config.php');

$successMsg = $errorMsg = '';

/* ===============================
   FORM SUBMISSION (PREPARED)
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errorMsg="";
    $cities = $_POST['citySupported'] ?? [];
    if (empty($cities)) {
    $errorMsg = "Please select at least one city.";
}

            $cityIds = array_map('intval', $cities);
            $cityIdList = implode(',', $cityIds);
            
            $cityNameArr = [];
            $cityNameSql = $mysqli->query("
                SELECT cityName
                FROM sm_city
                WHERE cityID IN ($cityIdList)
            ");
            
            while ($row = $cityNameSql->fetch_assoc()) {
                $cityNameArr[] = $row['cityName'];
            }
            
            $cityNamesCSV = implode(', ', $cityNameArr);


        $exp_id = (int) $_POST['exp_id'];
        
        $expName = '';
        $expSql = $mysqli->query("
            SELECT exp_Name
            FROM sm_experience_category
            WHERE exp_id = $exp_id
            LIMIT 1
        ");
        
        if ($expRow = $expSql->fetch_assoc()) {
            $expName = $expRow['exp_Name'];
        }

   $stmt = $mysqli->prepare("
    INSERT INTO sm_experience_partners
    (
        exppartner_Name,
        exp_id,
        citySupported,
        exppartner_CreatedDate,
        exppartner_status,
        exppartner_flag,
        exppartner_email_address,
        exppartner_cell_number,
        exppartner_instagram,
        exppartner_website
    )
    VALUES (?, ?, ?, NOW(), 0, 1, ?, ?, ?, ?)
");


    foreach ($cityIds as $cityID) {

            $stmt->bind_param(
                "siissss",
                $_POST['name'],
                $exp_id,
                $cityID,
                $_POST['email'],
                $_POST['cell'],
                $_POST['instagram'],
                $_POST['website']
            );
        
            if (!$stmt->execute()) {
                $errorMsg = "Database error while saving city records.";
                break;
            }
        }
        
        $stmt->close();
        
        if (!$errorMsg) {

                $successMsg = "Thank you! Your details have been submitted and we’ll reach out within 24–48 hours.";
            
                // Variables for email
               
            
                require_once('mailchimp/vendor/autoload.php');
                include('mc-thanks-for-experience-partnership-signup.php');
            }


}


/* ===============================
   LOAD DROPDOWN DATA
================================ */
$citySql = $mysqli->query("
    SELECT cityID, cityName
    FROM sm_city
    WHERE cityFlag = 1 And cityStatus=1
    ORDER BY cityName ASC
");

$expCatSql = $mysqli->query("
    SELECT exp_id, exp_Name
    FROM sm_experience_category
    WHERE exp_flag = 1 AND exp_status = 1
    ORDER BY exp_Name ASC
");
?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    
    
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Platesfull – Experience Partner Intake</title>
    <meta name="description" content="Platesfull">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo FAVICON; ?>">

    <!-- CSS Plugins -->
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/custom.css?v=1.22">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/responsive.css">
    <link rel="stylesheet" href="<?php echo $domainName; ?>/css/checkbox.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single { line-height: 48px; border: none; transition: 0.5s ease; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { display: none; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { color: var(--col-text); }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: var(--col-text); color: white; }
    </style>
    
  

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

        <section class="section section-auth py-5">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7 col-md-9">
            
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-4 p-md-5">
            
                                    <h3 class="mb-2">Become an Experience Partner</h3>
                                    <p class="text-muted mb-4">
                                        Share your details and we’ll connect you with clients looking for unique party experiences.
                                    </p>
            
                                    <?php if ($successMsg): ?>
                                        <div class="alert alert-success"><?= $successMsg ?></div>
                                    <?php elseif ($errorMsg): ?>
                                        <div class="alert alert-danger"><?= $errorMsg ?></div>
                                    <?php endif; ?>
            
                                    <form method="POST" class="row g-3" onsubmit="return validation();">
            
                                        <div class="col-12">
                                            <label class="form-label">Name / Business Name *</label>
                                            <input type="text" class="form-control" name="name" required>
                                        </div>
            
                                        <div class="col-12">
                                            <label class="form-label">Artist Category *</label>
                                            <select name="exp_id" class="form-select select2" required>
                                                <option value="">Select category</option>
                                                <?php while ($exp = mysqli_fetch_assoc($expCatSql)) { ?>
                                                    <option value="<?= $exp['exp_id']; ?>">
                                                        <?= htmlspecialchars($exp['exp_Name']); ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
            
                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" class="form-control" name="email" required>
                                        </div>
            
                                        <div class="col-md-6">
                                            <label class="form-label">Phone *</label>
                                            <input type="text" class="form-control" name="cell" required>
                                        </div>
            
                                        <div class="col-12">
                                            <label class="form-label">City Supported *</label>
                                            <select name="citySupported[]" class="form-select select2-multi" multiple required>

                                                <?php while ($city = mysqli_fetch_assoc($citySql)) { ?>
                                                    <option value="<?= $city['cityID']; ?>">
                                                        <?= htmlspecialchars($city['cityName']); ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
            
                                        <div class="col-md-6">
                                            <label class="form-label">Instagram</label>
                                            <input type="url" class="form-control" name="instagram">
                                        </div>
            
                                        <div class="col-md-6">
                                            <label class="form-label">Website</label>
                                            <input type="url" class="form-control" name="website">
                                        </div>
            
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" required>
                                                <label class="form-check-label">
                                                    I agree that Platesfull may share my details with interested clients.
                                                </label>
                                            </div>
                                        </div>
                                            <div class="form-input">
                                                                  <div class="single-input">
                                                                         <div class="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
                                                                        <span class="text-danger" id="errMsg"></span>
    
                                                                
                                                                </div>
                                                                  <span style='color:var(--col-secondary);' id="errMsg"></span>
                                            </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-dark w-100 py-2">
                                                Submit Application
                                            </button>
                                        </div>
            
                                    </form>
            
                                </div>
                            </div>
            
                        </div>
                    </div>
                </div>
            </section>

        <!---->

    </main>
    <!---->

    <!-- Footer -->
    <?php include('include-footer.php'); ?>
    <!---->

<script src="<?php echo $domainName; ?>/js/jquery-3.6.0.min.js"></script>
<script src="<?php echo $domainName; ?>/js/select2.min.js"></script>

    <script src="<?php echo $domainName; ?>/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="<?php echo $domainName; ?>/js/custom.js"></script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
        <script>
            $(document).ready(function () {
                $('.select2-multi').select2({
                    width: '100%',
                    placeholder: 'Select cities',
                    closeOnSelect: false,     // 👈 KEY FIX
                    allowClear: true
                });
            });
            </script>


<script type="text/javascript">

function validation() {
    var response = grecaptcha.getResponse();

    if (response.length === 0) {
        document.getElementById('errMsg').innerHTML = 'Please verify that you are not a robot.';
        return false;
    }

    document.getElementById('errMsg').innerHTML = '';
    return true;
}


</script>

  
</body>
</html>