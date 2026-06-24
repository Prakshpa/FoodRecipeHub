<?php
require_once "../functions/Connection.php";
$deleteIcon="../assets/demo/delete.JPG";
$ingredients=$categories=$procedure=$food="";
$sn=1;
$qty=$fErr=$user=$uname="";
$topic="Add Recipe";
$added=true;
$quantity=false;
$steps=$ing="";
$files=$ic=$qc='';
$fc="";
$action="Upload Recipe";
$recipe=$user='';
$type="free";
$price=0;
$user=0;
if(isset($_GET['usn'])) {
    $user=$_GET['usn'];
    $resultI=$conn->query("SELECT `id`, `Full Name` FROM users WHERE `id`=$user");
    if(!$resultI) die("An error occured");
    else if (mysqli_num_rows($resultI)==0) die("Unidentified user");
    else {
        $result=$resultI->fetch_assoc();
        $uname=$result['Full Name'].",$user";
    }
}else die("Authentication error");
if(isset($_GET['rsn'])) {
    $recipe=$_GET['rsn'];
    $resultI=$conn->query("SELECT * FROM `Recipes` WHERE `id`=$recipe AND Author=$user");
    if(!$resultI) die(mysqli_error($conn));
    else if(mysqli_num_rows($resultI)==0) die();
    else {
        $topic="Edit recipe";
        $info=$resultI->fetch_assoc();
        $food=$info['Food name'];
        $ing=$info['Ingredients'];
        $ingredients=$info['Ingredients'];
        $procedure=$info['Instructions'];
        $steps=$info['Instructions'];
        $files=$info['Help files'];
        $categories=$info['Categories'];
        $price=$info['price'];
    }
    $ingredients=explode(',,', $ingredients);
    $ingredients=preg_grep("/[a-z0-9 ]{5,}/", $ingredients);
    $c=1;
    for($i=0; $i<count($ingredients)-1; $i++){
        try{
            if (trim($ingredients[$i])!=''){
                $ingredient=explode('&&', $ingredients[$i]);
                $ic.="<tr> <td>".$c."</td> <td>$ingredient[0]</td> <td>$ingredient[1]</td> <td><button onclick='deleteRow(this, $c)'><img src='$deleteIcon'></button></td> </tr>";
                $c++;
            }
        }catch(Exception $e) { die($i);}
    }
    $steps=explode(',,', $steps);
    $c=1;
    for($i=0; $i<count($steps)-1; $i++){
        $qc.="<tr> <td>".$c++."</td> <td>$steps[$i]</td> <td><button onclick='deleteS(this, $c)'><img src='$deleteIcon'></button></td> </tr>";
    }
    $action="Save changes";
    $eachfile=explode(',,', $files);
    $fileCount=0;
    foreach($eachfile as $file){
        if(trim($file)!=''){
            if(preg_match("/\.jpg/i", $file) || preg_match("/\.png/i", $file) || preg_match("/\.jpeg/i", $file) || preg_match("/\.psd/i", $file)){
                $fc.="<span><img src='../assets/img/$file'/><button onclick='event.preventDefault(); deleteF($fileCount);'><img class=\"deleteIcon\" src=\"$deleteIcon\"></button></br></span>";
            }else {
                $fc.="<span><video src='../assets/video/$file' controls ></video><button onclick='event.preventDefault(); deleteF($fileCount);'><img src='$deleteIcon'></button></br></span>";
            }
        }
        $fileCount++;
    }
    // echo "<h1>Recipe of $food</h1>
    // <table> <caption>Ingredients</caption>
    // <tr> <th>S.No</th> <th>Ingredient</th> <th>Quantity</th> </tr> $ic </table> <br>
    // <table> <caption>Steps to prepare</caption>
    // <tr> <th>Step</th> <th>Instruction</th> </tr> $qc </table>
    // <div> $fc </div>";
}
// if(isset($_POST['addF'])){
//     if(isset($_FILES['file']['error']) && $_FILES['file']['error']==0){
//         if(move_uploaded_file($_FILES['file']['tmp_name'], $_FILES['file']['name'])) {
//             echo "File uploaded successfully";
//             $fErr='';
//             $files+=$_FILES['file']['name'];
//         }else $fErr="<br>Failed to upload file";
//     }else $fErr="<br>Choose an image or video file";
// }
if($_SERVER['REQUEST_METHOD']=="POST"){
    $added=false;
    if($files!=$_POST['files']){
        $newV=preg_grep("/[a-z0-9_\.]+/i", explode(",,", $_POST['files']));
        $oldV=preg_grep("/[a-z0-9_\.]+/i", explode(",,", $files));
        for($oc=0; $oc<count($oldV); $oc++){
            $present=false;
            for($nc=0; $nc<count($newV); $nc++){
                if($oldV[$oc]==$newV[$nc]){
                    $present=true; break;
                }
            }
            if(!$present){
                $dext=strtolower(substr($oldV[$oc], strrpos($oldV[$oc], ".")+1, 5));
                if($dext=="jpg" || $dext=="jpeg" || $dext=="png" || $dext=="gif"){
                    rename("../assets/img/{$oldV[$oc]}", "../assets/img/deleted.$dext");
                }else{
                    rename("../assets/video/{$oldV[$oc]}", "../assets/video/deleted.$dext");
                }
            }
        }
    }
    $files=$_POST['files'];
    $ingredient=$_POST['ingredients'];
    $procedure=$_POST['instructions'];
    if(strlen($ingredient)<10 && strlen($procedure)<10) die("Ingredient and procedure required");
    $category=$_POST['categories'];
    $categories=trim(strtolower($categories));
    $food=$_POST["name"];
    $type=$_POST['type'];
    if($type=="paid"){
        if(isset($_POST['price'])){
            $price=$_POST['price'];
        }else $price=0;
    }else $price=0;
    if(isset($_FILES['file0'])){
        for($i=0; $i<count($_FILES['file0']['name']) && $_FILES['file0']['name'][$i]!=""; $i++){
            $path="";
            $ext=strtolower(pathinfo($_FILES['file0']['name'][$i], PATHINFO_EXTENSION));
            $fileName=pathinfo($_FILES['file0']['name'][$i], PATHINFO_FILENAME);
            $dir=pathinfo($_FILES["file0"]['name'][$i], PATHINFO_DIRNAME);
            $base=pathinfo($_FILES['file0']['name'][$i], PATHINFO_BASENAME);
            if($ext=="jpg" || $ext=="jpeg" || $ext=="png" || $ext=="gif"){
                $path="../assets/img";
            }else{
                $path="../assets/video";
            }
            $fileTest=$_FILES['file0']['name'][$i];
            // if(preg_match("/(\.(png|jpg|jpeg|gif))$/i", $fileTest)!==false){
            //     $path="../assets/files";
            // }else $path="../assets/video";
            $tmpname="$path/$fileName.$ext";
            $j=0;
            while(file_exists($tmpname)){
                $fileName="$fileName\_$j";
                $tmpname="$path/$fileName.$ext";
                $j++;
            }
            if(move_uploaded_file($_FILES['file0']['tmp_name'][$i], $tmpname)) $files.="$fileName.$ext,,";
            else echo "Failed to upload file ".$i+1;
        }
    }else die ("Error");
    echo $files;
    if($topic!="Edit recipe") $sql="INSERT INTO `Recipes` (`Food name`, Ingredients, Instructions, `Help files`, Categories, Author, price) VALUES(\"$food\", \"$ingredient\", \"$procedure\", \"$files\", \"$category\", $user, $price)";
    else $sql="UPDATE Recipes SET `Food name`=\"$food\", Ingredients=\"$ingredient\", Instructions=\"$procedure\", `Help files`='$files', Categories=\"$category\", Author=$user, price=$price WHERE `id`=$recipe";
    if($conn->query($sql)){
        echo "Successful $topic";
        header("location:Profile.php?sn=$user");
    }else echo mysqli_error($conn);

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
        .deleteIcon{
            width: 30px;
        }
        tr button>img{
            height: 15px;
            width: 15px;
        }
    </style>
</head>
<body>
    <form method="post" enctype="multipart/form-data" data-netlify="true">
        <h2 id="title"><?php echo $topic;?></h2>
        <input type="text"  name="ingredients" id="" style="display: none;" value="<?php echo $ing; ?>">
        <input type="text" name="instructions" style="display: none;" value="<?php echo $procedure; ?>">
        <input type="text" id="filesdb" name="files" style="display: none;" value="<?php echo $files; ?>">
        <!-- <input type="text" name="" id=""> -->
        <input type="text" name="name" id="" placeholder="Food name" value="<?php echo $food; ?>" required><span id="nameErr"></span><br><br>
        <input type="text" name="categories" id="" placeholder="Food Category" value="<?php echo $categories; ?>"><br><br>
        
        <div id="Ingredients" name="ing">
            <h3>ingredients</h3>
            <table id="iL">
                <tr>
                    <th>S.N.</th>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                    <?php if (isset($_GET['rsn']) && $topic=="Edit recipe") echo $ic;?>
                </tr>
            </table>
            <span class="container">
                <input type="text" placeholder="Ingredient" name="ingredient">
                <input type="text" placeholder="Quantity" name="quantity">
                <button type="button" id="addI" >Add</button><br>
                <span id="iErr"></span>
                <span id="qErr"></span>
            </span>
        </div>
        <div id="steps">
            <h3>Steps</h3>
            <table id="step">
                <caption>Procedure</caption>
                <tr>
                    <th>S.No</th>
                    <th>Steps</th>
                    <th>Actions</th>
                </tr>
                <?php if($topic=="Edit recipe") echo $qc; ?>
            </table>
            <textarea name="step" id=""></textarea>
            <button type="button" id="addS">Add</button>
            <span id="sErr"></span>
        </div>
        <div id="files">
            <h2>Helping files</h2>
            <span id="filelist">
                <?php if($topic=="Edit recipe") echo $fc;?></span><br>
            <input type="file" name="file0[]" class="files" accept=".jpg, .png, .gif, .mp4, .jpeg, .ogg" multiple><br>
        </div><br>
        <div id="commerce">
            Recipe cost type: <select name="type" id="cost" onchange="change()">
                <option value="free" default>Free</option>
                <option value="paid" <?php if($type=="paid") echo "selected"; ?>>Paid</option>
            </select>
            <input type="number" value="<?php echo $price; ?>" name="price" id="paid" placeholder="Enter price for the recipe"><br>
        </div><br><br>

        <button type="submit" name="Submit"><?php echo $action;?></button>
    </form>
    <script type="text/javascript" src="../assets/js/addRecipe.js"></script>
</body>
</html>