<?php
include "../functions/Connection.php";
$login=$pass=$loginErr='';
if(isset($_GET['lo']) && $_GET['lo']=='1') {
    setcookie('Uname', '', -1);
    mysqli_close($conn);
    header("location:admin.php?login={$_GET['login']}", true);
    die();
}elseif(isset($_GET['aid']) && isset($_COOKIE['Uname'])){
    $aid=$_GET['aid'];
    $sql="DELETE FROM users WHERE login=\"$aid\" AND role=\"Administra\"";
    if(mysqli_query($conn, $sql)){
        $sql="DELETE FROM admins WHERE login=\"$aid\"";
        if(mysqli_query($conn, $sql)){
            if($aid == $_COOKIE['Uname']) setcookie("Uname", "", -1);
            echo("Success");
        }else echo("Failed");
    }else echo("Failed");
    exit(200);
}elseif(isset($_COOKIE['Uname']) && isset($_GET['login']) && $_COOKIE['Uname']==$_GET['login']) {
    $sql="SElECT id FROM users WHERE login=\"{$_GET['login']}\" AND role=\"Administra\"";
    $query=mysqli_query($conn, $sql);
    if($query){
        if($query->num_rows===1){
            $row=$query->fetch_assoc();
            setcookie("user", "{$row['id']}", time()+500, "/");
        }else{
            setcookie("Uname", "", -1);    
            header("Location:admin.php?login=", true);
        }
    }else die(mysqli_error($conn));
    // die($_COOKIE['Uname']);
}else header("location:Login.php", true);
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['Add'])){
        $login=$_POST['login'];
        // $pass=$_POST['pass'];
        if(empty(trim($login))) $loginErr="Required";
        elseif(filter_var(trim($login), FILTER_VALIDATE_EMAIL) || filter_var(trim($login), FILTER_VALIDATE_INT) && strlen(trim($login))==10) $loginErr="";
        else $loginErr="Invalid userId";
        // if(empty($pass)) $pass="admin";
        if($loginErr==''){
            $tlogin=trim($login);
            // $hPassword=password_hash($pass, PASSWORD_DEFAULT);
            $sql="SELECT * FROM `admins` WHERE login='$tlogin'";
            $query=mysqli_query($conn, $sql);
            if($query){
                if(mysqli_num_rows($query)>0){
                    $loginErr="Enter new userId";
                    echo "<script>alert('Email or Phone is already entered');</script>";
                }else{
                    $sql="INSERT INTO `admins`(login) VALUES('$tlogin')";
                    $query=mysqli_query($conn, $sql);
                    if($query){
                        header("location:admin.php?login={$_GET['login']}");
                        echo "Added admin successfully";
                    }else echo(mysqli_error($conn));
                }
            }else echo(mysqli_error($conn));
        }
    }
    if(isset($_POST['cancle'])){
        $login="";
        $pass="";
        $loginErr='';
        header("location:admin.php?login={$_GET['login']}");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        a{
            /* margin: 10px 50px; */
            background-color: blue;
            color: white;
            padding: 20px 30px;
        }
        div{
            height: fit-content;
        }
        img{
            height: 10px;
            width: 10px;
        }
        input[type="submit"]{
            color: green;
            background-color: aquamarine;
            font-size: large;
            border-radius: 30px;
            padding: 2px 5px;
        }
        tr img{
            height: 20px;
            font-size: small;
        }
    </style>
</head>
<body>
    <div style="display: flex;">
        <table style="margin-right: 100px;">
            <caption>Admins</caption>
            <tr>
                <th>SN</th>
                <th>Login</th>
                <th>Action</th>
            </tr>
            <?php 
            $admins="SELECT * FROM `admins`";
            $read=mysqli_query($conn, $admins);
            if($read){
                $sn=1;
                while($row=mysqli_fetch_assoc($read)){
                    $aid=$row['login'];
                    echo "<tr>
                            <td>$sn</td>
                            <td>$aid</td>
                            <td><button onclick=\"deleteA('$aid')\"><img class='deleteIcon' src='../assets/demo/delete.jpg' ></button></td>
                        </tr>";
                    $sn++;
                }
            }
            ?>
        </table>
        <div>
            <button type="button">Add admin</button>
            <form action="" method="post" id="addAdmin" style="display: content;">
                <input type="text" name="login" value="" placeholder="Email or phone" required>
                <span><?php echo $loginErr; ?></span><br>
                <!-- <input type="password" name="pass" placeholder="Password"><br> -->
                <input type="submit" name="Add" value="Add">
                <input type="reset" name="cancel" id="cancel" value="Cancel">
            </form>
        </div>
    </div><br>
    <nav style="display:flex; justify-content:space-around; background-color:lightgray; height:70px; position:relative; padding:5px;">
        <a href="partials/Members.php" target="display">Members</a>
        <a href="partials/Recipes.php" target="display">Recipes</a>
        <button type="submit" onclick="location.href='admin.php?lo=1'">Logout</button>
    </nav>
    <iframe src="" frameborder="0" width="100%" height="100%" name="display" style="position: absolute;"></iframe>
    <script type="text/javascript">
        var ajax=new XMLHttpRequest();
        document.querySelector("input[type=reset]").addEventListener("click", ()=>{
            document.getElementById("addAdmin").style.display='none';
        });
        document.querySelector("button[type=button]").addEventListener("click", ()=>{
            document.getElementById("addAdmin").setAttribute("style", "display:content");
        });
        ajax.onreadystatechange=()=>{
            if(ajax.readyState==4)
                if(ajax.status==200)
                    if(ajax.responseText=="Success") location.href="";
        }
        function deleteA(aid){
            ajax.open('POST', "admin.php?aid="+aid, true);
            ajax.send();
        }
    </script>
</body>
</html>