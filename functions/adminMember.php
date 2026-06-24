<?php
if(isset($_COOKIE["Uname"])){
    include "Connection.php";
    $qs="";
    if(isset($_GET['uid'])){
        $sql="DELETE FROM Users WHERE id={$_GET['uid']}";
        if(mysqli_query($conn, $sql)) echo "success";
        else echo mysqli_error($conn);
    }else{
        if(isset($_GET["id"])) $qs="WHERE id={$_GET['id']}";
        elseif(isset($_GET['login'])) $qs="WHERE login=\"{$_GET['login']}\" ";
        elseif(isset($_GET['name'])) $qs="WHERE `Full Name` LIKE \"%{$_GET['name']}%\" ";
        if(isset($_GET['order'])) $qs.="ORDER BY id {$_GET['order']}";
        elseif(isset($_GET['default'])){
            if($qs!="") $qs.="AND role=\"Member\"";
            else $qs="WHERE role=\"Member\"";
        }elseif($qs=="") die("Error");
        elseif(isset($_GET['name'])) $qs="WHERE `Full Name`='{$_GET['name']}'";
        $sql="SELECT id, `Full Name`, login, role FROM Users $qs";
        $query=mysqli_query($conn, $sql);
        if(!$query){
            echo("Error in query");
        }else if(mysqli_num_rows($query)==0) {
            echo("-,,No user found,,--,,--");
        }else{
            $result="";
            $row=mysqli_fetch_assoc($query);
            $result.="{$row['id']},,{$row['Full Name']},,{$row['login']},,{$row['role']}";
            while($row=mysqli_fetch_assoc($query)){
                $result.="\$\${$row['id']},,{$row['Full Name']},,{$row['login']},,{$row['role']}";
            }
            echo($result);
        }
    }
    mysqli_close($conn);
}else echo "Error in authenticating";