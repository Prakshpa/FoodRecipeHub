<?php
if(isset($_COOKIE['Uname'])){
    include "Connection.php";
    $qs=$result="";
    if(isset($_GET['rid'])){
        $sql="DELETE FROM Recipes WHERE id={$_GET['rid']}";
        if(mysqli_query($conn, $sql)) echo "success";
        else echo "Failed";
    }else{
        if(isset($_GET['id'])){
            $qs="WHERE id={$_GET['id']}";
        }elseif(isset($_GET['name'])){
            $qs="WHERE `Food name` LIKE\"%{$_GET['name']}%\"";
        }elseif(isset($_GET['author'])){
            $qs="WHERE Author={$_GET['author']}";
        }elseif(isset($_GET['cat'])){
            $qs="WHERE Categories LIKE '%{$_GET['cat']}%'";
        }elseif(isset($_GET['step'])){
            $qs="WHERE Instructions LIKE '%{$_GET['step']}%'";
        }elseif(isset($_GET['ing'])){
            $qs="WHERE Ingredients LIKE '%{$_GET['ing']}%'";
        }
        if($qs==""){
            echo "Query failed";
            mysqli_close($conn);
            exit(200);
        }else{
            $sql="SELECT * FROM Recipes $qs";
            $query=mysqli_query($conn, $sql);
            if(!$query){
                echo(mysqli_error($conn));
            }elseif(mysqli_num_rows($query)==0){
                echo "404--Not Found--xx----";
            }else{
                $row=mysqli_fetch_assoc($query);
                $result="{$row['id']}--{$row['Food name']}--{$row['Categories']}--{$row['Author']}--{$row['visits']} views";
                if(isset($_GET['step']) || isset($_GET['ing'])){
                    $haystack="";
                    $pos=0;
                    $num="";
                    if(isset($_GET['ing'])){
                        $haystack=$row['Ingredients'];
                        $pos=strpos($haystack, $_GET['ing']);
                    }else{
                        $haystack=$row['Instructions'];
                        $pos=strpos($haystack, $_GET['step']);
                    }
                    $ind=explode(",,", $haystack);
                    $num="total ".count($ind);
                    $begin=0;
                    $i=0;
                    $select="";
                    while($begin<=$pos){
                        $select=$ind[$i++];
                        $begin+=strlen($select)+2;
                    }
                    $result.="<br>".str_replace('&&', ': ', $select)."<br>$num";
                }
                while($row=mysqli_fetch_assoc($query)){
                    $result.="\$\${$row['id']}--{$row['Food name']}--{$row['Categories']}--{$row['Author']}--{$row['visits']} views";
                    if(isset($_GET['step']) || isset($_GET['ing'])){
                        $haystack="";
                        $pos=0;
                        $num="";
                        if(isset($_GET['ing'])){
                            $haystack=$row['Ingredients'];
                            $pos=strpos($haystack, $_GET['ing']);
                        }else{
                            $haystack=$row['Instructions'];
                            $pos=strpos($haystack, $_GET['step']);
                        }
                        $ind=explode(",,", $haystack);
                        $num="total ".count($ind);
                        $begin=0;
                        $i=0;
                        $select="";
                        while($begin<=$pos){
                            $select=$ind[$i++];
                            $begin+=strlen($select);
                        }
                        $result.="<br>".str_replace("&&", ": ", $select)."<br>$num";
                    }
                }
                echo($result);
            }
        }
    }
    mysqli_close($conn);
}else echo("Authentication error occured");
exit(200);