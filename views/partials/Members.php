<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php
    include ("../../functions/Connection.php");
    $sql="SELECT `id`, `Full Name`, login, role FROM `Users` ORDER BY role DESC, `Full Name` ASC, `id` DESC";
    $query=mysqli_query($conn, $sql);
    ?>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <nav id="search">
        <select name="" id="category">
            <option value="" disabled>Search category</option>
            <option value="default" default>Members</option>
            <option value="new">New</option>
            <option value="old">Old</option>
            <option value="id">ID</option>
            <option value="login">Login</option>
            <option value="name">Name</option>
        </select>
        <input type="search" id="name">
        <button type="button" onclick="search()">Search Member</button>
    </nav>
    <p id="message"></p>
    <table id="members">
        <caption>All Members</caption>
        <tr>
            <th>S.N.</th>
            <th>Name</th>
            <th>Login</th>
            <th>Position</th>
            <th>Delete</th>
        </tr>
        <?php
        if($query){
            
            while($row=mysqli_fetch_assoc($query)){
                $a=$row['id'];
                $position=$row['role'];
                echo '<tr>
                <td>'.$row['id'].'</td>
                <td>'.$row['Full Name'].'</td>
                <td>'.$row['login']."</td>
                <td>$position</td>
                <td><button type=\"button\" onclick=\"deleteM(this, {$row['id']})\"><img class=\"deleteIcon\" src=\"../../assets/demo/delete.jpg\" alt=\"delete\"></button>
                </td></tr>";
            }
        }
        ?>
    </table>
    <script type="text/javascript">
        var error="";
        var rnum=/^[0-9]+$/;
        var remail=/^[a-z]+([a-z0-9]*(\.[a-z]+[a-z0-9]*)?)(\@[a-z]+(\.[a-z]+)+){1}$/i;
        var rname=/^[a-z]+( [a-z]+){0,2}$/i;
        var message=document.getElementById('message');
        var table=`<caption>All Members</caption>
        <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Login</th>
        <th>Role</th>
        </tr>`;
        var members=document.getElementById("members");
        var ajax=new XMLHttpRequest();
        function search(){
            var inp=document.getElementById('name').value;
            var category=document.getElementById("category").value;
            message.innerText="";
            var tinput=inp.trim();
            var qs="";
            error="";
            if(category=="id"){
                var num=parseInt(tinput);
                if(tinput>0) qs="id="+parseInt(tinput);
                else error="Invalid ID";
            }else if(category=="login"){
                if(rnum.test(tinput)){
                    var num=parseInt(tinput);
                    if(num>9700000000 && num<9900000000) qs=`login=${num}`;
                    else error="Invalid mobile number";
                }else if(remail.test(tinput)) qs=`login=${tinput}`;
                else error="Invalid email";
            }else{
                if(rname.test(tinput)) qs=`name=${tinput}`;
                else if(tinput!="" || category=="name") error="Invalid name";

            }
            if(qs!="") qs+="&";
            if(category=="new") qs+="order=desc";
            else if(category=="old") qs+="order=asc";
            else if(category=="default") qs+="default=true";
            if(error==""){
                ajax.open("GET", "../../functions/adminMember.php?"+qs);
                ajax.send();
            }else message.innerText=error;
        }
        ajax.onreadystatechange=()=>{
            if(ajax.readyState==4){
                if(ajax.status==200){
                    var response=ajax.responseText;
                    members.innerHTML=table;
                    if(response=="success") location.href="";
                    else if(response.length<10) message.innerText=response;
                    else{
                        response=response.split("$$");
                        response.forEach(member => {
                            member=member.split(",,");
                            members.innerHTML+=`<tr>
                            <td>${member[0]}</td>
                            <td>${member[1]}</td>
                            <td>${member[2]}</td>
                            <td>${member[3]}</td>
                            <td><button type="button" onclick="delete(this, ${member[0]})">
                            <img class="deleteIcon" src="../../assets/demo/delete.jpg"/>
                            </button></td>
                            </tr>`;
                        });
                    }
                }
            }
        }
        function deleteM(e=HTMLButtonElement, id=0){
            var row=e.parentElement.parentElement;
            if(id>0){
                ajax.open("GET", "../../functions/adminMember.php?uid="+id);
                ajax.send();
            }
        }
    </script>
</body>
</html>