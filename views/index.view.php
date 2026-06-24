<?php

try{
    require "functions/Connection.php";
    require "functions/authenticate.php";
}catch(Error $e){
    if(isset($_GET['login'])) header("location: ../index.php?login={$_GET['login']}");
    else header("location: ../index.php");
}
$page="index";
if($error){
    header("location: views/Login.php");
    die($error);
}else{
    $page="home";
    setcookie("user", $sn, time()+1000);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Recipe Hub</title>
    <?php if($page=="home") {?>
        <link rel="stylesheet" href="assets/css/home.css">
    <?php } ?>
    <link rel="stylesheet" href="assets/css/indexs.css">
</head>
<body>
    <?php include "views/partials/NavBar.php"; ?>
    <span id="top"></span>
    <?php if($page=="home") {
        include "views/Home.php"; ?>
        <iframe id="myFrame" src="" width="1250" height="750" name="myFrame"></iframe>
    <?php }else { ?>
        <div>
            <h1>Welcome to Food Recipe Hub</h1>
            <p>Food Recipe Hub is a web site that allows users to share and access food recipes. It provides a platform for users to upload their own recipes, browse through a wide variety of recipes, and search for specific dishes based on their preferences. The site categorizes recipes based on factors such as upload time, price, popularity, and user searches. It also incorporates a recommendation algorithm to suggest the best recipes to users based on their search history and preferences. Additionally, the site includes payment integration with esewa for users who wish to purchase premium features or access exclusive content.</p>";
        </div>
    <?php } ?>
    <div id="about">
        <h3>About us</h3>
        <p>This web site is developed to allow the multiple users to share the food recipe that are stored in the database which can be accessed 
            by any users who visit the site by entering the food name and/or category(s). In the current state this site functions only in a single device. But 
            it is planned to be working in multiple devices after the site and database has been uploaded in an active domain address.<br>It divides the food recipes into
            various categories based on it's time of upload, price, visits and user's searches. Search based recommendation algorithm is used for recommending best food recipe 
            to the user. It also includes payment integration from esewa.
        </p>
    </div>
    <div id="contact">
        <h3>Contact us at</h3>
        <p> St. Lawrence College    Chabahil, Kathmandu <br>
            <a href="mailto:parajuliprakash28@gmail.com">Email us</a><br>
            <a href="https://facebook.com/prakash.parajuli.3576">Facebook</a><br>
            <a href="tel:+9779842515667">Phone</a>
        </p><br><br><br><br>
    </div>
    <!-- <a href="#top" id="top">Top</a> -->
    <script src="assets/js/functions.js"></script>
    <?php if($page=="home"){ ?>
        <script type="text/javascript" src="assets/js/home.js"></script>
    <?php }?>
    <script type="text/javascript" src="assets/js/index.js"></script>
</body>
</html>