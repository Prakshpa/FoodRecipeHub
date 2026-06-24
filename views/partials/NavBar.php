<?php 
try{
    require_once "./functions/Functions.php";
}catch(Exception $e){
    die("An error occured: ".$e);
}
if($pp!=""){
    if(strtolower($pp)!="capture.jpg") $pp="assets/img/".$pp;
    else $pp="assets/img/NoProfilePicture.png";
}
?>
<nav id="navigation">
    <a href="<?php echo profile(); ?>" id="profileI" target="myFrame"><img src="<?php echo $pp;?>" alt="My Profile" id="pp"></a>
    <a href="index.php?login=<?php echo click(); ?>" id="home" target="_self"> Recipe</a>
    <a href="views/helpDesk.html" id="helpDesk" target="myFrame">Get Help</a>
    <a href="#about" onclick="about()">About</a>
    <a href="#contact" onclick="contact()">Contact</a>
</nav>