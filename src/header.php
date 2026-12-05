<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title><?php echo $irpg_chan; ?> Idle RPG: <?php echo $irpg_page_title; ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!-- <link rel="stylesheet" type="text/css" href="https://necolas.github.io/normalize.css/3.0.2/normalize.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $BASEURL; ?>character.css">
    <link rel="icon" href="<?php echo $BASEURL; ?>favicon.ico" sizes="48x48">
    <link rel="icon" href="<?php echo $BASEURL; ?>art/mark.svg" type="image/svg+xml">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $BASEURL; ?>favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $BASEURL; ?>favicon-16x16.png">
    <link rel="apple-touch-icon" href="<?php echo $BASEURL; ?>apple-touch-icon.png">
    <link rel="manifest" href="<?php echo $BASEURL; ?>site.webmanifest">
    <meta name="theme-color" content="#16130f">
    <meta name="apple-mobile-web-app-title" content="IdleRPG">
    <!--<link rel="stylesheet" type="text/css" href="g7.css" />-->
</head>

<body class="d-flex flex-column h-100">
    <header class="site-header">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <a href="<?php echo $BASEURL; ?>" class="brand mb-3 mb-md-0 me-md-auto">
                    <img src="<?php echo $BASEURL; ?>art/mark.svg" alt="" width="40" height="40">
                    <span class="brand-name">IdleRPG</span>
                </a>

                <ul class="nav site-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php if ($BASEURL . 'index.php' == $_SERVER['PHP_SELF']) {
                                                            echo " active";
                                                        } ?>" href="<?php echo $BASEURL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($BASEURL . 'players.php' == $_SERVER['PHP_SELF']) {
                                                            echo " active";
                                                        } ?>" href="<?php echo $BASEURL; ?>players.php">Player Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($BASEURL . 'quest.php' == $_SERVER['PHP_SELF']) {
                                                            echo " active";
                                                        } ?>" href="<?php echo $BASEURL; ?>quest.php">Quest Info</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($BASEURL . 'worldmap.php' == $_SERVER['PHP_SELF']) {
                                                            echo " active";
                                                        } ?>" href="<?php echo $BASEURL; ?>worldmap.php">World Map</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://github.com/adamus1red/idlerpg-site/">Site Source</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <main class="flex-shrink-0" role="main">
        <div class="site-main">
            <div class="container">
