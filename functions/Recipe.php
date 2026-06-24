<?php 
require_once "Connection.php";
$food=$cat='';
$i=0;
$recipes=[];
if(isset($_GET['view'])){
    if($_GET['view']=="true"){
        $sql="SELECT `id`, `Food name`, `Help files`, Categories, price, visits FROM `Recipes` ";
        $result=mysqli_query($conn, $sql);
        if(!$result) echo mysqli_error($conn);
        elseif(mysqli_num_rows($result)==0) echo "No Recipes";
        else {
            while($row=$result->fetch_assoc()){
                $files=explode(",,", $row['Help files']);
                $files=preg_grep("/[A-Za-z0-9\D]{4,}/", $files);
                $files=implode(",,",$files);
                $recipes[$i++]="{$row['id']}--{$row['Food name']}--$files--{$row['Categories']}--{$row['price']}--{$row['visits']}";
                // $recipes[$i]=implode("--", $array);
                // $i++;
            }
            // $recipes=$array;
            echo implode("$$", $recipes);
        }
    }else{
        $sn=(int)($_GET['view']);
        $sql="SELECT id, Ingredients, Instructions, visits FROM `Recipes` WHERE id=$sn";
        $result=mysqli_query($conn,$sql);
        $more="";
        $less="";
        $li=0;
        $begin=0;
        $start=0;
        $ss=0;
        $si="";
        if(!$result) echo mysqli_error($conn);
        elseif($result->num_rows==0) echo("Query failed"); 
        else{
            $row=$result->fetch_assoc();
            $visits=$row["visits"] ?? 0;
            $ingredients=preg_grep("/[a-z0-9]/", explode(",,",$row['Ingredients'])) ?? [];
            $steps=preg_grep("/[a-z]/", explode(",,", $row['Instructions'])) ?? [];
            $iCount=count($ingredients);
            $sCount=count($steps);
            $result="$iCount ingredients, $sCount steps<br>";
            $found=false;
            foreach ($ingredients as $value){
                if($found) break;
                $si=substr($value, 0, strpos($value, "&&"));
                $values=explode(" ",$si);
                foreach($steps as $step){
                    $begin=strlen($step);
                    $sw=0;
                    if(stripos($step, $si)===false){
                        if($more) continue;
                        else foreach($values as $word){
                            if(strpos($step, $word)!==false){
                                $sw++;
                                if(strpos($step, $word)<$begin) $begin=strpos($step, $word);
                                if($sw==count($values)){
                                    $ss=$step;
                                    $more=$value;
                                    $start=$begin;
                                }elseif($sw>$li){
                                    $ss=$step;
                                    $less=$value;
                                    $li=$sw;
                                    $start=$begin;
                                }
                            }
                        }
                    }else{
                        $aPoint=stripos($step, $si);
                        $slength=strlen($step);
                        $start=strrpos($step, " ", $aPoint-2-$slength);
                        if(strlen($step)-$start<20 && strlen($step)>30)
                            $start=(strlen($step)-strrpos($step, " ", $start-2-$slength)<30)? strrpos($step, " ", $start-2-$slength) : $start;
                        $aPoint=(strlen($step)-$start>30)? 20+$start:strlen($step);
                        $finish=(strpos($step, " ", $aPoint)>=$aPoint)? strpos($step, " ", $aPoint)-1 : strlen($step);
                        $ins=(strlen($step)>30)? (($finish-$start>30)? substr(substr($step, $start, $finish-$start), 0, 30) : substr($step, $start, $finish-$start))  : $step;
                        // $result.=`{str_replace("&&", ": ", $more)}<br>$ins<br>`;
                        $result.=str_replace("&&", ": ", $value)."<br>$ins<br>";
                        $found=true;
                        break;
                    }
                }                    
            }
            if(!$found){
                if($more){
                    // $aPoint=$start;
                    $slength=strlen($ss);
                    $start=((strrpos($ss, " ", ($start>2)? $start-2-$slength:$slength)>0)? strrpos($ss, " ", $start-2-$slength)+1 : 0);
                    if(strlen($ss)-$start<20 && $slength>30)
                        $start=($slength-strrpos($ss, " ", -20)<30)? strrpos($ss, " ", -20) : $start;
                    $aPoint=((strlen($ss)-$start>30)? 20+$start:strlen($ss));
                    $finish=((strpos($ss, " ", $aPoint)>=$aPoint)? strpos($ss, " ", $aPoint)-1 : $slength);
                    $ins=substr($ss, $start, $finish-$start);
                    $ins=(($finish-$start>30)? substr($ins, 0, 30) : $ins);
                    $ins=(strlen($ss)>30)?  $ins : $ss;
                    // $result.=`{str_replace("&&", ": ", $more)}<br>$ins<br>`;
                    $result.=str_replace("&&", ": ", $more)."<br>$ins<br>";
                }elseif($less){
                    $start=($start<2)? 0:$start-2;
                    $start=(strrpos($ss, " ", $start-strlen($ss))>0)? strrpos($ss, " ", $start-strlen($ss))+1 : 0;
                    if(strlen($ss)-$start<20 && strlen($ss)>30)
                        $start=(strlen($ss)-strrpos($ss, " ", -20)<30)? strrpos($ss, " ", -20) : $start;
                    $aPoint=(strlen($ss)-$start>30)? 20+$start:strlen($ss);
                    $finish=(strpos($ss, " ", $aPoint)>=$aPoint)? strpos($ss, " ", $aPoint)-1 : $aPoint;
                    $ins=substr($ss, $start, $finish-$start);
                    $ins=((strlen($ins)>30)? substr($ins, 0, 30) : $ins);
                    $ins=(strlen($ss)>30)?  $ins : $ss;
                    $result.=str_replace("&&", ": ", $less)."<br>$ins<br>";
                    // $result.=`{str_replace("&&", ": ", $less)}<br>$ins<br>`;
                    // $result.=str_replace("&&", ": ", $less)."<br>$ss<br>";
                }else{
                    $si=$ingredients[0];
                    $ss=$steps[0];
                    $start=($start<2)? 0:$start-2;
                    $start=(strrpos($ss, " ", $start-strlen($ss))>0)? strrpos($ss, " ", $start-strlen($ss))+1 : 0;
                    if(strlen($ss)-$start<20 && strlen($ss)>30)
                        $start=(strlen($ss)-strrpos($ss, " ", -20)<30)? strrpos($ss, " ", -20) : $start;
                    $aPoint=(strlen($ss)-$start>30)? 20+$start:strlen($ss);
                    $finish=(strpos($ss, " ", $aPoint)>0)? strpos($ss, " ", $aPoint)-1 : $aPoint;
                    $ins=substr($ss, $start, $finish-$start);
                    $ins=((strlen($ins)>30)? substr($ins, 0, 30) : $ins);
                    $ins=(strlen($ss)>30)?  $ins : $ss;
                    // $result.="{str_replace('&&', ': ', $si)}<br>$ins<br>";
                    $result.=str_replace("&&", ": ", $si)."<br>$ins<br>";
                    // $result.=str_replace("&&", ": ", $si)."<br>$ss<br>";
                }
            }
            echo $result;
        }
    }
}else echo "Error";
?>