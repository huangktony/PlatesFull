<?php
 include('include-config.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f9f9f9;
        }
        .thank-you-box {
            background: white;
            padding: 2rem 3rem;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
    </style>
    
      <?php include('include-gtag.php'); ?>
      
 
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MZMV5WDJ');</script>
<!-- End Google Tag Manager -->


</head>
<body>
    <div class="thank-you-box">
        <h1>Thank you for submitting your request!</h1>
        <p>We will respond to you within 24 hours.</p>
        <p>Returning to homepage in 5 seconds...</p>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "<?php echo $domainName; ?>";
        }, 5000); // redirects home after 5 seconds
    </script>
    
       
   <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MZMV5WDJ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

</body>
</html>

