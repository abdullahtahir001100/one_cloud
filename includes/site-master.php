<?php



    $page = substr(basename($_SERVER['PHP_SELF']), 0, -4);



    if ($_SERVER['HTTP_HOST'] != 'localhost') {



        $baseurl = "https://herosolutions.com.pk/breera/one_cloud/";



    } else {



        $baseurl = "http://localhost/one_cloud/";



    }



?>







<meta charset="utf-8">



<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

<meta name="title" content="ONECLOUD">

<meta name="description" content="ONECLOUD">

<meta property="og:type" content="website">

<meta property="og:url" content="<?= $baseurl ?>">

<meta property="og:title" content="ONECLOUD">

<meta property="og:description" content="ONECLOUD">

<meta property="og:image" content="<?= $baseurl ?>assets/images/logo.png">

<meta property="twitter:card" content="thumbnail">

<meta property="twitter:url" content="<?= $baseurl ?>">

<meta property="twitter:title" content="ONECLOUD">

<meta property="twitter:description" content="ONECLOUD">

<meta property="twitter:image" content="<?= $baseurl ?>assets/images/logo.png">

<!-- Css files -->



<!-- Bootstrap Css -->



<link type="text/css" rel="stylesheet" href="<?= $baseurl ?>assets/css/bootstrap.min.css">



<!-- Main Css -->



<link type="text/css" rel="stylesheet" href="<?= $baseurl ?>css/App.css?v=0.1">



<!-- Media-Query Css -->



<!-- commonCss Css -->



<link type="text/css" rel="stylesheet" href="<?= $baseurl ?>assets/css/commonCss.css">

<!-- Favicon -->



<link type="image/png" rel="icon" href="<?= $baseurl ?>assets/images/favicon.png">



