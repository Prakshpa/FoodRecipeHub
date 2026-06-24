<?php
include("../functions/Connection.php");
function dd($var)
{
    echo "<pre>";
    var_dump($var);
    echo "</pre>";
    die();
}
// dd($query);
$update=false;
$sn=$ingredients=$steps=$files=$food=$ic=$qc=$fc='';
if(isset($_GET['recipe']) && isset($_GET['user']) && $_COOKIE['user']==$_GET['user']){
    $sn=$_GET['recipe'];
    $query=$conn->query("SELECT * FROM Users WHERE `id`={$_COOKIE['user']}");
    if(!$query){ echo "Error 1"; }
    if(mysqli_num_rows($query)==0) die();
}else die("An error occured");
$sql="SELECT * FROM `Recipes` WHERE `id`=$sn";
$query=$conn->query($sql);
if($query){
    if(mysqli_num_rows($query)==0) die();
    $recipe=$query->fetch_assoc();
    $ingredients=$recipe['Ingredients'];
    $steps=$recipe['Instructions'];
    $food=$recipe['Food name'];
    $files=$recipe['Help files'];
    $price=$recipe['price'];
    if($recipe["Author"]==$_COOKIE['user']) $update=true;
}else die("An error occured.");
if(isset($_COOKIE['searches'])){
    $searches=$_COOKIE['searches'];
    while(strlen($searches)>200){
        $searches=explode("<foodName>",$searches,2);
        if(strlen($searches[1])>strlen($searches[0])){
            if(strpos($searches[1], ",")!==false){
                $searches[1]=substr($searches[1], strpos($searches[1], ",")+1, strlen($searches[1]));
            }elseif(strpos($searches[1], " ")!==false){
                $searches[1]=substr($searches[1], strpos($searches[1], " ")+1, strlen($searches[1]));
            }else{
                $searches[1]=substr($searches[1], strlen($searches[1])-190+strlen($searches[0]), 190);
            }
        }else{
            if(strpos($searches[0], ",")!==false){
                $searches[0]=substr($searches[0], strpos($searches[0], ",")+1, strlen($searches[0]));
            }elseif(strpos($searches[0], " ")!==false){
                $searches[0]=substr($searches[0], strpos($searches[0], " ")+1, strlen($searches[0]));
            }else{
                $searches[0]=substr($searches[0], strlen($searches[0])-190+strlen($searches[0]), 190);
            }
        }
        $searches=implode("<foodName>", $searches);
    }
    $sql="UPDATE users SET searches='$searches' WHERE id={$_COOKIE['user']}";
    $query=$conn->query($sql);
    if(!$query) echo mysqli_error($conn);
    setcookie("A", "", -1);
}else echo "No cookie found for searches";
if($price>0 && !$update){
    $query=mysqli_query($conn, "SELECT * FROM purchases WHERE User={$_GET['user']} AND Recipe=$sn");
    if(!$query) die(mysqli_error($conn));
    elseif(mysqli_num_rows($query)==0) header("location:checkout.php?user={$_COOKIE['user']}&&recipe=$sn");
}
// if(isset($_COOKIE['visits'])){
//     $visits=$_COOKIE['visits'];
//     if(!preg_match("/[ ]?($sn){1}[ ]?/",$visits)) {
        $sql="UPDATE Recipes SET visits=visits+1 WHERE id=$sn";
        $query=$conn->query($sql);
        if(!$query) echo mysqli_error($conn)+"Error 2";
//         else {
//             if(strlen($visits)>40) $visits=substr($visits, strpos($visits, " ", strlen($visits)-40)+1, 40);
//             setcookie("visits", "$visits $sn", time()+60*60);
//         }
//     }else echo "Recipe is visited again";
// }else{
//     $sql="UPDATE Recipes SET visits=visits+1 WHERE id=$sn";
//     $query=$conn->query($sql);
//     if(!$query) echo mysqli_error($conn)+"Error 2";
//     else {
//         setcookie("visits", "$sn", time()+60*60*24);
//     }
// }
$ingredients=explode(',,', $ingredients);
$ingredients=preg_grep("/[a-z0-9]/", $ingredients);
$c=1;
foreach($ingredients as $ingredient){
    $ingredient=explode('&&', $ingredient);
    $ic.="<tr> <td>".$c++."</td> <td>$ingredient[0]</td> <td>$ingredient[1]</td> </tr>";
}
$steps=explode(',,', $steps);
$steps=preg_grep("/[a-z]/", $steps);
$c=1;
foreach($steps as $step){
    $qc.="<tr> <td>".$c++."</td> <td>$step</td> </tr>";
}
$files=explode(',,', $files);
$files=preg_grep("/[a-z0-9_ \s\-\.]/", $files);
foreach($files as $file){
    $file=trim($file);
    if(preg_match("/[(\.jpg)|(\.png)|(\.jpeg)|(\.psd)]$/i", $file)){
        $fc.="<a href='../assets/img/$file'><img src='../assets/img/$file' class='file'></a>";
    }else $fc.="<a href='../assets/video/$file'><video class='file' src='../assets/video/$file' controls></a>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        .file{
            width: 500px;
        }
    </style>
</head>
<body>
    <h1>Recipe of <?php echo $food; ?></h1>
    <table style="float:inline-start; margin:0px 50px">
        <caption>Ingredients</caption>
        <tr> 
            <th>S.No</th>
            <th>Ingredient</th>
            <th>Quantity</th>
        </tr> <?php echo $ic; ?>
    </table>
    <table>
        <caption>Steps to prepare</caption>
        <tr>
            <th>Step</th>
            <th>Instruction</th>
        </tr> <?php echo $qc; ?>
    </table><br><br>
    <div id="files" style="margin: 20px 30px; justify-content: space-around"> <?php echo $fc; ?> </div>
</body>
</html>