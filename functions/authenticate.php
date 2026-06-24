<?php
$pp=$name=$sn='';
$result=$category=$sn="";
$radd="";
$login="";
$error="";
$searches="";
if(isset($_GET['usn']) || isset($_GET['login'])){
    if(isset($_GET['usn'])){
        $sn=$_GET['usn'];
        $radd="`id`=$sn";
    }elseif(isset($_GET['login']) && isset($_COOKIE['login']) && $_COOKIE['login']==$_GET['login']){
        $login=$_GET['login'];
        $radd="`login`='$login'";
    }else{
        $error="Authentication failed";
    }
    if(!$error){
        $query=$conn->query("SELECT * FROM `users` WHERE $radd AND `role`!=\"react\"");
        if(!$query){
            $error=mysqli_error($conn);
        }elseif(mysqli_num_rows($query)==0){
            $error="Unidentified user";
        }else{
            $error="User Identified";
            while($info=$query->fetch_assoc()){
                if($info['role']!="Member" && $info['role']!="Administrator") continue;
                $error="";
                $pp=$info['PP'];
                $name=$info['Full Name'];
                $sn=$info['id'];
                $login=$info['login'];
                if(isset($_COOKIE['logout']) || !isset($_COOKIE['login'])) $error="Login First";
                elseif($_COOKIE['login']!=$login) $error="Authentication error";
                $searches=$info['searches'];
                break;
            }
        }
    }
}else $error="Login for better experience";