<?php
try{
    require_once "functions/authenticate.php";
}catch(Error $e){
    die("An error occured: ".$e);
}
if($error){
    echo $error;
}else{
    if(!isset($_COOKIE['A'])) setcookie("A", $searches, time()+1000, "/");
}
?>
<div id="content">
    <a target="myFrame" id="addRecipe" class="option" href="views/addRecipe.php?usn=<?php echo $sn;?>"><img src="assets/demo/add.jpg" alt="+"></a>
    <form id="browse">
        <span id="flex">
            <input type="text" id="cat" placeholder="Type category"><br>
            <select name="categories" id="foodCat">
                <option value="" disabled>Food category</option>
                <option value="Recommend" selected>Recommend</option>
                <option value="Trending">Trending</option>
                <option value="Cheap">Cheapest</option>
                <option value="Latest">Latest</option>
                <option value="Oldest">Oldest</option>
            </select>
        </span>
        <span id="search">
            <input type="search" name="food" id="food">
            <input type="submit" name="" onsubmit="event.preventDefault(); searchRecipes();" id="searchRecipe" value="Search">
        </span>
    </form><br>
    <h3 id="category">Recommended</h3>
    <div id="recipes">
        <a href="" class="dish" key="0">empty</a>
        <a href="" class="dish" key="1">empty</a>
        <a href="" class="dish" key="2">empty</a>
        <a href="" class="dish" key="3">empty</a>
        <a href="" class="dish" data-key="4" onmouseover="summarize(this)" onclick="check(this, this.event)" onmouseleave="revert()">empty</a>
    </div> 
</div>