var aboutE=document.getElementById("about");
var contactE=document.getElementById("contact");
var myFrame=document.getElementById("myFrame");
var top=document.getElementById("top");
var profileE=document.getElementById("profileI");
var helpE=document.getElementById("helpDesk");
var home=document.getElementById("content");
var toggle=["none", "block"];
var ai=0, ci=0, pi=0, hi=1;
function about(){
    contactE.style.display=toggle[ci=0];
    aboutE.style.display=toggle[ai=(ai+1)%2];
    if(ai==0) location.href="#top"
}
function frame(){
    location.href="#";
    aboutE.style.display=toggle[ai=0];
    contactE.style.display=toggle[ci=0];
    myFrame.style.display=toggle[pi=(pi+1)%2];
}
function contact(){
    aboutE.style.display=toggle[ai=0];
    contactE.style.display=toggle[ci=(ci+1)%2];
    if(ci==0) location.href="#top";
}
helpE.addEventListener("click", function(){
    try{
        console.log("Working good");
        home.style.display=toggle[pi];
        frame();
    }catch(e){
        console.log("Error");
    }
});
profileE.addEventListener("click", function(e){
    if(home==null){
        e.preventDefault();
        location.href="views/Login.php";
    }else{
        home.style.display=toggle[pi];
        frame();
    }
});

aboutE.addEventListener("focusout", ()=>{
    aboutE.style.display="none";
    header_remove("#about");
});
contactE.addEventListener("focusout",()=>{
    contactE.style.display="none";
    
});
aboutE.addEventListener("mouseleave", ()=>{
    aboutE.style.display=toggle[ai=0];
    location.href="#top";
});
contactE.addEventListener("mouseleave", ()=>{
    contactE.style.display=toggle[ci=0];
    location.href="#top"
})