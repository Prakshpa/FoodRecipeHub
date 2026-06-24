<?php
function profile(){
    $header="views/Profile.php?sn={$GLOBALS['sn']}";
    setcookie("sn", "{$GLOBALS['sn']}", time()+100000, "/");
    return $header;
}
function click(){
    if(isset($_COOKIE['logout'])) {
        header("location: views/Login.php");
        die;
    }
    setcookie("Uname", $GLOBALS['login'], time()+10000); 
    return $GLOBALS['login'];
}

?>