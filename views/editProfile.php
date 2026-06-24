<?php
include "../functions/Connection.php";
$pp=$name=$pw=$query='';
$sn=-1;
if(isset($_REQUEST['sn'])) {
    $sn=$_GET['sn'];
    echo $sn;
    $sql="SELECT `id`, `Full Name`, PP FROM `users` WHERE `id`=$sn";
    $query=mysqli_query($conn, $sql);
    if(!$query) echo mysqli_error($conn);
    elseif(mysqli_num_rows($query)==0) die("unidentified user id");
    else {
        if($data=mysqli_fetch_assoc($query)){
            $name=$data['Full Name'];
            $pp=$data['PP'];
        }
    }
}elseif(isset($_COOKIE['sn'])) $sn=$_COOKIE['sn'];
else header("location:Login.php");
if(isset($_POST['change'])){
    $query=false;
    if($_POST['id']!='' && preg_match("/^[a-zA-Z ]{3,}$/", trim($_POST['id']))){
        $name=trim($_POST['id']);
    }
    if(isset($_FILES['pp'])){
        $ext=strtolower(pathinfo($_FILES['pp']['name'], PATHINFO_EXTENSION));
        $fileName=pathinfo($_FILES['pp']['name'], PATHINFO_FILENAME);
        $dir=pathinfo($_FILES["pp"]['name'], PATHINFO_DIRNAME);
        $base=pathinfo($_FILES['pp']['name'], PATHINFO_BASENAME);
        $j=0;
        if($ext!="" && "$fileName.$ext"!=$pp){
            if($pp!="NoProfilePicture.png")
            if(rename("../assets/img/$pp", "../assets/img/deleted.$ext")){
                while(file_exists("../assets/img/$fileName.$ext")){
                    $fileName="$fileName\_$j";
                    $j++;
                }
            }else die ("failed to perform update");
            if(move_uploaded_file($_FILES['pp']['tmp_name'], "../assets/img/$fileName.$ext")) {
                $pp="$fileName.$ext";
                echo "file upload success";
            }else echo "file upload failed";
        }
    }
    $query=$conn->query('UPDATE `users` SET `Full Name`="'.$name.'", PP="'.$pp.'" WHERE `id`='.$sn);
    if($query){
        // header("location:Profile.php?sn=$sn");
        echo "<script>alert(\"Profile updated successfully\");</script>";
        header("Location:Profile.php?sn=$sn", true);
        
    }else {
        // header("location:Profile.php?sn=$sn");
        echo mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Change Profile</h3>
    <form method="post" enctype="multipart/form-data" target="_self"> 
        Profile Picture: <input type="file" name="pp" id="pp" value="" accept=".jpg, .jpeg, .png, .gif"><br>
        Name: <input type="text" name="id" id="name" value="<?php echo $name;?>"><br>
        <button type="submit" name="change">Save</button>        
    </form>
    <!-- <script type="text/javascript" src="action.js"></script> -->
</body>
</html>