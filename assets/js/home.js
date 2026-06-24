const A=getcookie("A"), user=getcookie("user");
var temp=new Array(), temp1,  temp2, temp3=new Array(), foods, temp4;
var myFrame=document.getElementById("myFrame");
var content=document.getElementById("content");
var catElement=document.getElementById("foodCat");
var cat="", food="", fn=0, mn=0;
var ajax=new XMLHttpRequest();
var rajax=new XMLHttpRequest();
var gridElement=document.getElementById("recipes");
var foodList="";
var selection_type="main";
var category=document.getElementById("category");
var entered=false;
var date=Date.now();
var recipe=new Array(), picture=new Array(), pick="", paidRecipes=0, totalPrice=0;
var element=null, html="";
var summaries=new Array({rId:0, html:"", initial:""});
var countS=-1;
var catE=document.getElementById("cat");
var foodE=document.getElementById("food");
var summary="";
var error=0, rerror=0;
var rId=0;
var mmatching=new Array(40);
mmatching.fill(-1, 0, 40);
var matching=new Array(40);
matching.fill(-1,0,40);
var fmatched=new Array(40);
fmatched.fill(-1,0,40);
document.getElementById("addRecipe").addEventListener("click", ()=>{
    content.style.display="none";
    myFrame.style.display="block";
    console.log(myFrame);
})
rajax.onreadystatechange=()=>{
    if(rajax.readyState==4){
        if(rajax.status==200){
            try {
                if(rajax.responseText.indexOf("<b>Fatal error")>0){
                    console.log(rajax.responseText);
                    throw new Error("Error when summarizing");
                }
                var r=`${summary}${rajax.responseText}`;
                html=element.innerHTML;
                if(countS<20) countS++;
                else countS=0;
                summaries[countS]={rId:rId, html:r, initial:html};
                element.innerHTML=r;
                entered=true;
            } catch (error) {
                var r=summary+"Additional unknown";
                console.log(error);
                html=element.innerHTML;
                entered=true;
                element.innerHTML=r;
            }
        }
    }
}
function revert(){
    if(entered){
        element.innerHTML=html;
        entered=false;
    }
}
gridElement.addEventListener("click", function(e){
    if(e.target && e.target.matches("a")){
        var anchor=e.target.closest("#recipes a");
        content.style.display="none";
        myFrame.style.display="block";
    }
});
function cloneArray(array=new Array, length=0){
    var clone=new Array(length);
    for (var i=0; i<length; i++)clone[i]=array[i];
    return clone;
}
ajax.onreadystatechange=()=>{
    if(ajax.readyState==4){
        if(ajax.status==200){
            try{
                foodList=ajax.responseText;
                temp1=foodList.split("$$");
                fn=temp1.length;
                temp=new Array(fn);
                temp2=cloneArray(temp1, fn);
                temp3=new Array(fn);
                temp4=cloneArray(temp1, fn);
                for(var i=0; i<fn; i++){
                    temp[i]=temp1[fn-1-i];
                    for(var j=fn-1; j>i; j--){
                        var foods2=temp2[j].split("--").concat(temp2[j-1].split("--"));
                        if(parseInt(foods2[5])>parseInt(foods2[11])){ 
                            var tempFood=temp2[j-1];
                            temp2[j-1]=temp2[j];
                            temp2[j]=tempFood;
                        }
                        foods2=temp4[j].split("--").concat(temp4[j-1].split("--"));
                        if(parseFloat(foods2[4])<parseFloat(foods2[10])){
                            var tempFood=temp4[j];
                            temp4[j]=temp4[j-1];
                            temp4[j-1]=tempFood;
                        }
                    }
                }
                foods=cloneArray(temp, fn);
                searchRecipes(true);
                foods=cloneArray(temp3, fn);
                category.innerHTML=catElement.value;
                for(var i=0; i<fn; i++){
                    recipe=foods[i].split("--");
                    var price=parseFloat(recipe[4]);
                    if(price>0){
                        totalPrice+=price;
                        paidRecipes++;
                    } 
                    picture=recipe[2].split(",,");
                    pick="NoThumbnail.jpg";
                    for(var j=0; j<picture.length; j++){
                        if(/.jpg$/i.test(picture[j]) || /.jpeg$/i.test(picture[j]) || /.png$/i.test(picture[j]) || /.gif$/i.test(picture[j])){
                            pick=picture[j];
                            break;
                        }else console.log(picture[j]);
                    }
                    pick="assets/img/"+pick;
                    if(i==0) gridElement.innerHTML=foodRef(recipe[0], user, 0, pick, recipe[1], recipe[4]);
                    else gridElement.innerHTML+=foodRef(recipe[0], user, i, pick, recipe[1], recipe[4]);
                    error=0;
                }
            }catch(e){
                error++;
                if(error<10){
                    ajax.open("GET", "functions/Recipe.php?view=true");
                    ajax.send();
                }else{
                    error=0;
                    console.log(e);
                    // alert(e);
                }
            }
        }
    }
}
ajax.open("GET", "functions/Recipe.php?view=true");
ajax.send();
catElement.addEventListener("selectstart", ()=>{
    date=Date.now();
});
function foodRef(rid, uid, k, pick, name, price){
    return `<a target="myFrame" href="views/viewRecipe.php?recipe=${rid}&&user=${uid}" class="dish" data-key="${k}" onmouseover="summarize(this)" onmouseleave="revert()"><img src="${pick}"><br>${name}<br>price:${price}</a>`
}
catElement.addEventListener("change", ()=>{
    date=Date.now();
    if(catElement.value=="Latest"){
        foods=cloneArray(temp, fn);
    }else if(catElement.value=="Oldest"){
        foods=cloneArray(temp1, fn);
    }else if(catElement.value=="Trending"){
        foods=cloneArray(temp2, fn);
    }else if(catElement.value=="Recommend"){
        console.log(temp3);
        foods=cloneArray(temp3, fn);
    }else if(catElement.value=="Cheap"){
        foods=temp4;
    }
    console.log(foods);
    searchRecipes();
});
document.getElementById("searchRecipe").addEventListener("click", function(e){
    e.preventDefault();
    searchRecipes();
});
function searchRecipes(a=false){
    var searches=A;
    var allMatch=",";
    var mn=0;
    fmatched.fill(-1, 0, 40);
    if(searches=="") searches="Default";
    if(searches.indexOf("<foodName>")<0){
        searches=searches+"<foodName>";
    }
    if(foods && foods[0]!="" && foods[0].length>10){
        var r0=foods[0].split("--");
        if(r0.length!=6){
            console.log("Error in recipe");
            return;
        }
    }else return;
    searches=searches.split("<foodName>",2);
    if(a){
        food=(searches[1])? ((searches[1].trim())? searches[1].trim().toLowerCase():"") : "";
        cat=(searches[0])? ((searches[0].trim())? searches[0].trim().toLowerCase():"") : "";
        console.log(cat+" and "+ food);
    }else{
        cat=catE.value;
        cat=(cat!="")? ((cat.trim()!="")? cat.trim().toLowerCase():"") : "";
        food=foodE.value;
        food=(food)? ((food.trim())? food.trim().toLowerCase():"") : "";
    }
    if(fn==0){
        gridElement.innerHTML="<span><h3>No Recipes available</h3></span>";
        return;
    }
    if(cat!="" || food!=""){
        var matches=new Array(fn);
        matches.fill(0,0,fn);
        var matched=new Array(fn);
        matched.fill(0,0,fn);
        var fmatches=new Array(fn);
        fmatches.fill(0,0,fn);
        var i=0, k=0;
        if(cat!=""){
            var catt=new Array();
            if(cat.length>5){
                catt=cat.split(/[ \,]+/);
            }else catt[0]=cat;
            category.innerText=catElement.value+" of the category";
            foods.forEach(single => {
                var single_split=single.split("--");
                var foodCat=(single_split[3])? single_split[3].toLowerCase():"0";
                for(var j=0; j<catt.length; j++){
                    if(foodCat.indexOf(catt[j])>=0){
                        matches[i]++;
                    }
                    if(matches[i]>0 && j==catt.length-1) {
                        matched[i]=single_split[0];
                        matching[i++]=k;
                    }
                }
                k++;
            });
            mn=i;
            var ml=i;
            for(var j=0; j<ml-1 && matches[j]>0; j++){
                if(matches[j]<matches[j+1]){
                    var tempes=matches[j];
                    var temped=matched[j];
                    var temping=matching[j];
                    matches[j]=matches[j+1];
                    matches[j+1]=tempes;
                    matched[j]=matched[j+1];
                    matched[j+1]=temped;
                    matching[j]=matching[j+1];
                    matching[j+1]=temping;
                }
                if(j==ml-2){
                    ml--;
                    j=-1;
                }
            }
            if(a){
                for(i=0; i<mn; i++){
                    temp3[i]=foods[matching[i]];
                    allMatch+=`${matching[i]},`;
                }
                if(food==""){
                    for(var j=0; j<fn && i<fn; j++){
                        if(allMatch.indexOf(`,${j},`)==-1){
                            temp3[i++]=foods[j];
                        }
                    }
                    return;
                }
            }else{
                if(searches[0].indexOf(cat)>=0){
                    var point=searches[0].indexOf(cat);
                    var point1=point+cat.length;
                    var searched_cat=searches[0];
                    while(point>0){
                        if(searched_cat[point]==" " || searched_cat[point]==","){
                            point++;
                            break;
                        }
                        point--;
                    }
                    while(point1<searches[0].length){
                        if(searched_cat[point1]==" " || searched_cat[point1]==",") break;
                        point1++;
                    }
                    var cat_full= searches[0].substring(point, point1);
                    searches[0] = searches[0].replace(cat_full, "");
                    searches[0]+=`,${cat_full}`;
                }else {
                    for(var j=0; j<catt.length; j++) if(searches[0].indexOf(catt[j])>=0){
                        // var point=searches[0].substring(searches[0].lastIndexOf(" ", searches[0].indexOf(cat[j]-searches[0].length))+1, searches[0].indexOf(" ", searches[0].indexOf(cat[j])+cat[j].length))
                        // if(point.length>cat[j].length) cat[j]=point;
                        var point=searches[0].indexOf(catt[j]);
                        var point1=point+catt[j].length;
                        var searched_cat=searches[0];
                        while(point>0){
                            if(searched_cat[point]==" " || searched_cat[point]==","){
                                point++;
                                break;
                            }
                            point--;
                        }
                        while(point1<searches[0].length){
                            if(searched_cat[point1]==" " || searched_cat[point1]==",") break;
                            point1++;
                        }
                        var catt_full= searches[0].substring(point, point1);
                        searches[0] = searches[0].replace(catt_full, "");
                        searches[0]+=`,${catt_full}`;
                    }else searches[0]+=","+catt[j];
                }
            }
        }
        if(food!=''){
            var h=0;
            var fmatching=new Array(fn);
            fmatching.fill(0,0,fn);
            k=0;
            foods.forEach(single=>{
                single=single.split("--");
                var food_single=single[1].toLowerCase();
                if(a){
                    var food_div=food.split(/[ ,]+/);
                    for(i=0; i<food_div.length; i++){
                        if(food_single.indexOf(food_div[i])>=0){
                            fmatching[k]++;
                        }
                        if(i==food_div.length-1 && fmatching[k]>0){
                            fmatches[k]=single[0];
                            fmatched[k++]=h;
                        }
                    }
                }else if(food_single.indexOf(food)>=0){
                    fmatched[k]=h;
                    fmatches[k++]=single[0];
                }
                // else{
                //     var temp_food=food.split(/[ ,]+/);
                //     var a=0;
                //     temp_food.forEach(word=>{
                //         searches[1].replace(word, "");
                //     });
                //     searches[1]+=","+food;
                // }
                h++;
            });
            if(a){
                for(i=0; i<k; i++){
                    for(var j=k-1; j>i; j--){
                        if(fmatching[j]>fmatching[j-1]){
                            var tempes=fmatches[j];
                            var temped=fmatched[j];
                            var temping=fmatching[j-1];
                            fmatching[j-1]=fmatching[j];
                            fmatching[j]=temping;
                            fmatches[j]=fmatches[j-1];
                            fmatches[j-1]=tempes;
                            fmatched[j]=fmatched[j-1];
                            fmatched[j-1]=temped;
                        }
                    }
                }
                console.log(k+"k "+mn+"mn");
                var l=0, m=mn;
                if(mn==0 || k==0){
                    for(var j=mn; j<k; j++){
                        temp3[mn++]=foods[fmatched[j]];
                        allMatch+=`${fmatched[j]},`;
                    }

                    for(var j=0; j<fn && mn<fn; j++){
                        if(allMatch.indexOf(`,${j},`)<0){
                            console.log(allMatch);
                            console.log(j);
                            temp3[mn++]=foods[j];
                        }
                    }
                    return;
                }
                const setF=new Set(fmatched);
                const used=new Set();
                for(i=0; i<mn; i++){
                    const idx=matching[i];
                    if(setF.has(idx)){
                        temp3[l++]=foods[idx];
                        used.add(idx);
                    }
                }
                for(i=0; i<mn; i++){
                    const idx=matching[i];
                    if(!used.has(idx)){
                        temp3[l++]=foods[idx];
                        used.add(idx);
                    }
                }
                for(i=0; i<k; i++){
                    const idx=fmatched[i];
                    if(!used.has(idx)){
                        temp3[l++]=foods[idx];
                        used.add(idx);
                    }
                }
                for(i=0; i<fn && l<fn; i++){
                    if(!used.has(i)) temp3[l++]=foods[i];
                }
                // for(i=0; i<k; i++){
                //     for(var j=0; j<mn; j++){
                //         if(matching[j]==fmatched[i]){
                //             var temp_index=temp3[l];
                //             temp3[l++]=temp3[fmatched[i]];
                //             if(l<j) for(var n=l; n<=j; n++){
                //                 var temp_index1=temp3[n];
                //                 temp3[n]=temp_index;
                //                 temp_index=temp_index1;
                //             }
                //             else 
                //             break;
                //         }
                //         if(j==mn-1){
                //             temp3[m++]=foods[fmatched[i]];
                //             allMatch+=`${fmatched[i]},`;
                //         }
                //     }
                // }
                // for(i=0; i<fn && m<fn; i++){
                //     if(allMatch.indexOf(`,${i},`)<0) temp3[m++]=foods[i];
                // }
                return;
            }else if(searches[1].indexOf(food)>0){
                var index=searches[1].indexOf(food);
                var point=0;
                var singles=searches[1].split(",");
                var singles_length=singles.length;
                for(i=0; i<singles_length; i++){
                    if(point>index){
                        var temp_single=[singles[i-1], singles[i]];
                        for(var j=i-1; j<singles_length-2; j++) singles[j]=singles[j+1];
                        singles[singles_length-2]=temp_single[0];
                        singles[singles_length-1]=temp_single[1];
                        searches[1]=singles.join(",");
                        break;
                    }else if(singles[i].indexOf(food)>=0){
                        var temp_single=singles[i];
                        for(var j=i; j<singles.length-1; j++) singles[j]=singles[j+1];
                        singles[singles.length-1]=temp_single;
                        searches[1]=singles.join(",");
                        break;
                    }
                }
            }else searches[1]+=","+food;
        }
        if(food==''){
            var max=i;
            selection_type="category";
            if(matches[0]>0) {
                recipe=foods[matching[0]].split("--");
                picture=recipe[2].length>4? recipe[2].split(",,"):"";
                pick="NoThumbnail.jpg";
                for(var c=0; c<picture.length; c++){
                    if(/.jpg$/i.test(picture[c]) || /.png$/i.test(picture[c]) || /.jpeg$/.test(picture[c]) || /.psd$/i.test(picture[c])){
                        pick=picture[c];
                        break;
                    }
                }
                pick=`assets/img/${pick}`;
                gridElement.innerHTML=foodRef(recipe[0], user, 0, pick, recipe[1], recipe[4]);
                for(var i=1; i<max && matching[i]>=0; i++){
                    recipe=foods[matching[i]].split("--");
                    pick="NoThumbnail.jpg";
                    if(recipe[2].length>4){
                        picture=recipe[2].split(",,");
                        for(var c=0; c<picture.length; c++){
                            if(/.jpg$/i.test(picture[c]) || /.jpeg$/i.test(picture[c]) || /.png$/i.test(picture[c]) || /.psd$/.test(picture[c])){
                                pick=picture[c];
                                break;
                            }
                        }
                    }
                    pick=`assets/img/${pick}`;
                    gridElement.innerHTML+=foodRef(recipe[0], user, i, pick, recipe[1], recipe[4]);
                }
            }else gridElement.innerHTML="<span><h2>No Recipe Found</h2></span>"
        }else if(cat==""){
            selection_type="food";
            if(fmatches[0]>0){
                recipe=foods[fmatched[0]].split('--');
                picture=recipe[2].length>=5? recipe[2].split(",,"):"";
                pick="NoThumbnail.JPG";
                for(var c=0; c<picture.length; c++){
                    if(/.jpg$/i.test(picture[c]) || /.jpeg$/.test(picture[c]) || /.png$/i.test(picture[c]) || /.psd$/i.test(picture[c])){
                        pick=picture[c];
                        break;
                    }
                }
                pick=`assets/img/${pick}`;
                gridElement.innerHTML=foodRef(recipe[0], user, fmatched[0], pick, recipe[1], recipe[4]);
                for(var i=1; i<fn && fmatched[i]!=-1; i++){
                    recipe=foods[fmatched[i]].split("--");
                    picture=recipe[2].length>=5? recipe[2].split(",,"):"";
                    pick="NoThumbnail.jpg";
                    for(var j=0; j<picture.length; j++){
                        if(/.jpg$/i.test(picture[j]) || /.jpeg$/i.test(picture[j]) || /.png$/i.test(picture[j]) || /.psd$/i.test(picture[j])){
                            pick=picture[j];
                            break;
                        }
                    }
                    pick=`assets/img/${pick}`;
                    gridElement.innerHTML+=foodRef(recipe[0], user, fmatched[i], pick, recipe[1], recipe[4]);
                }
            }else gridElement.innerHTML="<h2>Couldn't find food by name</h2>";
        }else{
            selection_type="more";
            var mmatched=new Array(fn);
            // mmatched.fill(-1, 0, fn);
            var j=0;
            for(var i=0; i<matches.length && matches[i]>0; i++){
                for(var k=0; k<fmatched.length && fmatched[k]>0; k++){
                    if(fmatches[k]==matched[i]){
                        mmatched[j]=matched[i];
                        break;
                    }
                }
                if(mmatched[j]>0) {
                    mmatching[j++]=matching[i];
                }
            }
            if(mmatched[0]>0){
                recipe=foods[mmatching[0]].split("--");
                picture=recipe[2].length>=5? recipe[2].split(",,"):"";
                pick="NoThumbnail.jpg";
                for(var i=0; i<picture.length && recipe[2].length>=7; i++){
                    if(/.jpg$/i.test(picture[i]) || /.jpeg$/i.test(picture[i]) || /.png$/i.test(picture[i]) || /.psd$/i.test(picture[i])){
                        pick=picture[i];
                        break;
                    }
                }
                pick=`assets/img/${pick}`;
                gridElement.innerHTML=foodRef(recipe[0], user, 0, pick, recipe[1], recipe[4]);
                for(var i=1; i<fn && mmatched[i]>0; i++){
                    recipe=foods[mmatching[i]].split("--");
                    picture=recipe[2].length>=5? recipe[2].split(",,"):"";
                    pick='NoThumbnail.jpg';
                    for(var j=0; j<picture.length && recipe[2].length>=7; j++){
                        if(/.jpg$/i.test(picture[j]) || /.jpeg$/i.test(picture[j]) || /.png$/i.test(picture[j]) || /.psd$/i.test(picture[j])){
                            pick=picture[j];
                            break;
                        }
                    }
                    pick=`assets/img/${pick}`;
                    gridElement.innerHTML+=foodRef(recipe[0], user, i, pick, recipe[1], recipe[4]);
                }
            }else gridElement.innerHTML="<h2>Couldn't find food</h2>";
        }
        searches[0]=filter(searches[0]);
        searches[1]=filter(searches[1]);
        // setcookie("searches", searches.join("<foodName>"),time()+1000000);
        setcookie("searches", searches.join("<foodName>"), 1000);
    }else showRecipes(a);
}
function filter(value){  
    // var validity=/^[a-zA-Z0-9_ \-\'\.\,]+$/;
    var numChar=/^[a-zA-Z0-9]/;
    var numCharI=/[a-zA-Z0-9]$/;
    if(!value) return value;          
    else{
        value=(value.toLowerCase()).trim();
        value=value.replace(/[^a-zA-Z0-9_\s'.,]/g, "");
        value=value.trim();
    }
    while(!numChar.test(value) && value!="") {
        value=value.substring(1);
        if(value=='') return value;
    }
    while(!numCharI.test(value) && value!="") {
        value=value.substring(0, value.length-1);
        // if(value[])
        if(value=="") return value;
    }
    value=value.replace(/[\t]+/g, ' ');
    value=value.replace(/[ ]{2,}/g, ' ');
    value=value.replace(/[\']{2,}/g, "'");
    value=value.replace(/[\, ]{2,}/g, ',');
    return value;
}
function showRecipes(a=false){
    if(a){
        temp3=cloneArray(foods, fn);
        return;
    }
    category.innerHTML=catElement.value;
    for(var i=0; i<fn; i++){
        const recipe=foods[i].split("--");
        picture=recipe[2].split(",,");
        pick="NoThumbnail.jpg";
        for(var j=0; j<picture.length; j++){
            if(/.jpg$/i.test(picture[j]) || /.jpeg$/i.test(picture[j]) || /.png$/i.test(picture[j]) || /.psd$/i.test(picture[j])){
                pick=picture[j];
                break;
            }
        }
        pick=`assets/img/${pick}`;
        if(i==0) gridElement.innerHTML=foodRef(recipe[0], user, 0, pick, recipe[1], recipe[4]);
        else gridElement.innerHTML+=foodRef(recipe[0], user, i, pick, recipe[1], recipe[4]);
    }
}
gridLayout(gridElement);
function gridLayout(e = new HTMLElement()){
    var width=e.offsetWidth;
    if(width<250){
        // e.style="display : grid; grid-template-cols : 100%; grid-template-rows : auto"
        e.style.gridTemplateColumns="1fr";
    }else if(width<500){
        e.style.gridTemplateColumns="1fr 1fr 1fr 1fr"
    }else if(width<750){
        e.style.gridTemplateColumns="1fr 1fr 1fr"
    }else if(width<1000){
        e.style.gridTemplateColumns="1fr 1fr 1fr 1fr"
        // e.style.gap=""
    }else{
        e.style.gridTemplateColumns="1fr 1fr 1fr 1fr 1fr";
    }
    // var body=document.getElementsByTagName("body");
    // var main=body.item(0)
    // if(main.offsetHeight<500){
    //     e.style.gridTemplateRows="100px";
    //     e.style.gridAutoRows="100px";
    //     e.style.gridRow="span 1"
    // }else if(main.offsetHeight<1000){
    //     e.style.gridTemplateRows="200px"
    //     e.style.gridAutoRows="200px";

    // }else if(main.offsetHeight<1500){
    //     e.style.gridTemplateRows="30%";
    //     e.style.gridAutoRows="30%";
    // }else if(main.offsetHeight<2000){
    //     e.style.gridTemplateRows="40%";
    //     e.style.gridAutoRows="40%";
    // }else{
    //     e.style.gridTemplateRows="30%"
    //     e.style.gridAutoRows="30%"
    // }
}
document.addEventListener("change", (ev)=>{
    gridLayout(gridElement);
});
function summarize(e){
    if(date+1000<Date.now()){
        date=Date.now();
    }else{
        date=Date.now();
        return;
    }
    var keyWords=["non-veg","cook", "taste", "tasty", "veg", "sweet", "sour", "salt", "medicine", "cultural", "home", "fry", "health", "organic","meat"];
    element=e;
    var index=element.dataset.key;
    var haystack=e.getAttribute("href");
    rId=parseInt(haystack.substring(28));
    if(rId<=0) return;
    for(var i=0; i<summaries.length; i++){
        // debugger;
        if(rId==summaries[i].rId){
            if(summaries[i].html==element.innerHTML){
                element.innerHTML=summaries[i].initial;
                html=element.innerHTML;
            }else{
                html=element.innerHTML;
                element.innerHTML=summaries[i].html;
            }
            return;
        }
    }
    var recipe="";
    try {
        if(selection_type=="main"){
            recipe=foods[index].split("--");
        }else if(selection_type=="category"){
            recipe=foods[matching[index]].split("--");
        }else if(selection_type=="food"){
            recipe=foods[fmatched[index]].split("--");
        }else if(selection_type=="both"){
            recipe=foods[mmatching[index]].split("--");
        }else return;        
    } catch (error) {
        console.log(error);
        return;
    }
    console.log(recipe);
    var recat=recipe[3];
    var visits=recipe[5];
    var files=recipe[2].split(",,");
    var fileCount=files.length;
    var tmpfc=fileCount;
    var filext="";
    for(var i=0; i<tmpfc; i++){
        if(files[i]){
            if(files[i].lastIndexOf('.')>0) filext+=`${files[i].substring(files[i].lastIndexOf("."))}, `;
            else fileCount--;
        }else fileCount--;
    }
    var fadd=`${fileCount} files`;
    if(fileCount>0) fadd+=` with ${filext}`;
    var price=parseFloat(recipe[4]);
    if(recat.length<=30) kadd=recat;
    else{
        kmatch=0;
        kadd=",";
        keyWords.forEach(element => {
            if(recat.indexOf(element)>=0){
                kmatch++;
                var i=recat.indexOf(element);
                var e=element.length+1;
                if(recat[i+e]!=","){
                    var next=recat.substring(i+e,recat.indexOf(" ", i+e));
                    if(next.indexOf("less")>=0 || next.indexOf("free")>=0 || (recat.indexOf("is not necessary", i+e)>0 && recat.indexOf("is not necessary", i+e)<i+e+5) || (recat.indexOf("isn't necessary", i+e)>0 && recat.indexOf("isn't necessary", i+e)<i+e+5)) kadd+="no "+element+",";
                }
                if(recat[i-1]!=","){
                    var previous=recat.substring(recat.lastIndexOf(",",i-1), i-1);
                    if(previous.indexOf("no")>0 || previous.indexOf("without")>0 || previous.indexOf("less")>0 || previous.indexOf("don't")>0) kadd=(kadd.indexOf("no "+element)>0)? kadd.replace("no "+element,element) : kadd.replace(element,"no "+element);
                }
                if(kadd.indexOf(element)<0) kadd+=element+",";
            }
        });
        if(kadd.length>30) kadd=kadd.substring(1,31);
        else if(kadd==",") kadd=recat.substring(0,20);
        else kadd=filter(kadd);
    }
    if(price==0) summary=`${recipe[1]} is ${kadd}<br>free<br>`;
    else if(price>=totalPrice/paidRecipes) summary=`${recipe[1]} is ${kadd}<br>It's price ${recipe[4]} is above average<br>`;
    else summary=`${recipe[1]} is ${kadd}<br>It's price ${recipe[4]} is below average<br>`;
    summary+=`visits=${visits}<br>${fadd}<br>`;
    rajax.open("GET", "functions/Recipe.php?view="+rId);
    rajax.send();
}