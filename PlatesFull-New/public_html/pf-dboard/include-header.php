<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title><?php echo TITLE; ?> | <?php echo $pageTitle; ?></title>
    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />
    <!---->

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/flag-icons.css" />
    <!---->

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/rtl/core.css" />
    <link rel="stylesheet" href="../assets/vendor/css/rtl/theme-default.css" />
    <!---->

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/dropzone/dropzone.css" />
    <link rel="stylesheet" href="../css/datatables.min.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    <link rel="stylesheet" href="../css/multi-select.css" />
    
    <link rel="stylesheet" href="../assets/vendor/libs/select2/select2.css" />
    <!---->
    
    <!-- Page CSS -->
    <?php if($_SESSION['pfd-details']['roleID'] == 999) { ?>
    <link rel="stylesheet" href="../css/chef-dashboard.css" />
    <?php } ?>
    <!---->

    <!-- Page CSS -->
    <?php if($_SESSION['pfd-details']['roleID'] != 999) { ?>
    <link rel="stylesheet" href="../css/admin-dashboard.css" />
    <?php } ?>
    <!---->
    
    <!-- Tabs CSS -->
    <?php if($_SERVER['SCRIPT_NAME'] == '/pf-dboard/adm-chef-profile.php') { ?>
    <link rel="stylesheet" href="../css/tabs.css">
    <?php } ?>
    
    <!-- JS Plugins -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
    <!---->
    
    <script src="https://cdn.tiny.cloud/1/6lmtyequatk8fxj4fbm86qas30gejl9tdo41ul1th0wudagn/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
    
    <link rel="stylesheet" href="../css/slim.min.css">
    
    <style>
        .bootstrap-select .dropdown-menu.inner a[aria-selected="true"] { background: var(--col-bg-primary-light) !important; }
        .light-style .bootstrap-select .dropdown-toggle { height: var(--48px); color: var(--col-text); font-family: var(--font-heading); font-size: var(--font-normal); font-weight: var(--font-500); border: var(--2px) solid var(--col-border); }
    </style>
    <style>
        /* Highlight Quick Menu Wizard in sidebar */
        .pf-highlight-wizard > .menu-link{
          background: rgba(255,193,7,.18);
          border: 1px solid rgba(255,193,7,.35);
          border-radius: 10px;
          font-weight: 700;
        }
        .pf-highlight-wizard > .menu-link:hover{
          background: rgba(255,193,7,.26);
        }
        .pf-highlight-wizard .menu-icon{
          color: #f0b90b;
        }
        </style>

</head>