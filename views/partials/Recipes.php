<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    if(!isset($_COOKIE['user'])) die("Error in authentication");
    include "../../functions/Connection.php";
    $recipes="";
    $sql="SELECT `id`, `Food name`, `Help files`, Author FROM Recipes";
    $qry=mysqli_query($conn, $sql);
    if(!$qry) echo mysqli_error($conn);
    else{
        $sn=1;
        while($row=mysqli_fetch_assoc($qry)){
            $pick="NoThumbnail.jpg";
            $file=$row['Help files'];
            if($file!=""){
                $files=explode(",,", $file);
                for($i=0; $i<count($files); $i++){
                    $pos=strrpos($files[$i], ".")+1;
                    $ext=strtolower(substr($files[$i], $pos, 4));
                    if($ext=="jpg" || $ext=="png" || $ext=="jpeg" || $ext=="gif"){
                        $pick=$files[$i];
                        break;
                    }
                }
            }
            $recipes.="<tr>
                <td>$sn</td>
                <td><a href=\"../viewRecipe.php?recipe={$row['id']}&user={$_COOKIE['user']}\" target=\"_new\">".$row['Food name']."<img src='../../assets/img/$pick'></a></td>
                <td>".$row["Author"].`</td>
                <td><button type="button" onclick='delete(this, {$row['id']})><img src="../../assets/demo/delete.jpg" class="delete"></button> </td>
                </tr>`;
                $sn++;
        }
    }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <nav id="search">
        <select id="cat">
            <option value="" disabled>Search Category</option>
            <option value="name">Name</option>
            <option value="cat">Category</option>
            <option value="id">ID</option>
            <option value="author">Author</option>
            <option value="ing">Ingredients</option>
            <option value="step">Steps</option>
        </select>
        <input type="search" name="search" id="input">
        <button type="button" id="search">Search</button>
    </nav>
    <p id="message"></p>
    <table id="recipes">
        <caption id="recipeCat">All Recipes</caption>
        <tr>
            <th id="sn">SN</th>
            <th id="rName">Recipe</th>
            <th id="creator">Creator</th>
            <th id="delete"></th>
        </tr>
        <?php echo $recipes;?>
    </table>
    <script type="text/javascript">
        var cat=document.getElementById("cat");
        var input=document.getElementById("input");
        var message=document.getElementById("message");
        var recipes=document.getElementById("recipes");
        var rnum=/^[0-9]$/;
        var rname=/^[a-z]+(((\'s )?[a-z]+)?( [a-z]+)*)*$/i;
        var ajax=new XMLHttpRequest();
        document.getElementById("search").addEventListener("click", ()=>{
            message.innerText="";
            var error="";
            var opt=cat.value;
            var inp=input.value;
            if(inp=="" || inp.trim()=="") {
                error="Enter something";
            }else{
                inp=inp.trim();
            }
            var get="";
            if(error==""){
                if(opt=="name"){
                    if(rname.test(inp))get="name="+inp;
                    else error="Invalid food name";
                }else if(opt=="cat"){
                    if(rname.test(inp)) get="cat="+inp.toLowerCase();
                    else error="Invalid category";
                }else if(opt=="id"){
                    if(rnum.test(inp)) get="id="+inp;
                    else error="Invalid id";
                }else if(opt=='author'){
                    if(rnum.test(inp)) get="author="+inp;
                    else error="Invalid author id";
                }else if(opt=="ing"){
                    if(rname.test(inp)) get="ing="+inp.toLowerCase();
                    else error="Invalid ingredient format";
                }else if(opt=="step"){
                    if(rname.test(inp)) get="step="+inp.toLowerCase();
                    else error="Invalid step format";
                }
            }
            if(error!="") message.innerText=error;
            else{
                ajax.open("GET", "../../functions/adminRecipe.php?"+get);
                ajax.send();
            }
        });
        ajax.onreadystatechange=()=>{
            if(ajax.readyState==4){
                if(ajax.status==200){
                    var response=ajax.responseText;
                    if(response=="success") location.href="";
                    recipes.innerHTML=`<caption>All Recipes</caption>
                    <tr>
                        <th>ID</th>
                        <th>Food Name</th>
                        <th>Categories</th>
                        <th>Author</th>
                        <th>Extras</th>
                        <th>Option</th>
                    </tr>`;
                    if(response.length<10){
                        message.innerText="Recipe not found";
                    }else{
                        var recipeArray=response.split("$$");
                        recipeArray.forEach(recipe=>{
                            if(recipe.length<10) return;
                            recipe=recipe.split("--");
                            recipes.innerHTML+=`<tr>
                                <td>${recipe[0]}</td>
                                <td>${recipe[1]}</td>
                                <td>${recipe[2]}</td>
                                <td>${recipe[3]}</td>
                                <td>${recipe[4]}</td>
                                <td>
                                    <button onclick="deleteR(${recipe[0]})"><img src="../../assets/demo/delete.jpg" class="icon"></button>
                                    <button onclick="summarize(${recipe[0]})"><img src="../../assets/demo/explain.jpg" class="icon"></button>
                                </td>
                            </tr>`;
                        });                        
                    }
                }
            }
        }
        function deleteR(rid){
            if(rid>0){
                ajax.open("GET", "../../functions/adminRecipe.php?rid="+rid);
                ajax.send();
            }
        }
        function summarize(e){
            alert ("Search using value using particular category of value");
        }
    </script>
</body>
</html>