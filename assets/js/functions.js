function getcookie(name){
    name=name+"=";
    var ca=document.cookie.split("; ");
    for(var i=0; i<ca.length; i++){
        let c=ca[i];
        if(c.indexOf(name)==0) {
            return decodeURIComponent(c.substring(name.length));
        }
    }
    return "";
}
function setcookie(name, value, time){
    document.cookie=`${name}=${encodeURIComponent(value)}; expires=${Date.now()+time}; path=/`;
}
function filter(value){  
    // var validity=/^[a-zA-Z0-9_ \-\'\.\,]+$/;
    var numChar=/^[a-zA-Z0-9]/;
    var numCharI=/[a-zA-Z0-9]$/;
    if(!value) return value;          
    else{
        value=(value.toLowerCase()).trim();
        value=value.replace(/[^a-zA-Z0-9_\s\-'.,]/g, "");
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
    value=value.replace(/[\t|\s{2,}]/g, ' ');
    value=value.replace(/[\- ]{2,}/g, '-');
    value=value.replace(/[\' ]{2,}/g, "'");
    value=value.replace(/[\,]{2,}/g, ',');
    return value;
}