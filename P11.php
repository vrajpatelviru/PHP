<?php
$ary = array(12,22,1,23,4,5,33,10,55,6);
function assort($ary){
    $n = count($ary);

    for($i = 0;$i < $n-1;$i++ ){
        for($j = 0;$j <$n-$i-1;$j++){
            if($ary[$j] >$ary[$j+1]){
                $temp = $ary[$j];
                $ary[$j] = $ary[$j+1];
                $ary[$j+1] =$temp;
            }
        }
    }
    echo implode(", ",$ary);
}

function dssort($ary){
    $n = count($ary);

    for($i = 0;$i < $n-1;$i++ ){
        for($j = 0;$j <$n-$i-1;$j++){
            if($ary[$j] < $ary[$j+1]){
                $temp = $ary[$j];
                $ary[$j] = $ary[$j+1];
                $ary[$j+1] =$temp;
            }
        }
    }
    echo implode(", ",$ary);
}

function maxi($ary){
    $max = $ary[0];
    foreach($ary as $value){
        if($max < $value){
            $max = $value;
        }
        
    }
    echo $max;
}

function mini($ary){
    $mini = $ary[0];
    foreach($ary as $value){
        if($mini > $value){
            $mini = $value;
        }
        
    }
    echo $mini;
}
?>
<html>
<body>
    <table border=1>
        <tr>
            <td>Array:</td>
            <td>
                <?php
                   echo implode(", ",$ary);
                ?>
            </td>
        </tr>
        <tr>
            <td>Ascending Array</td>
            <td>
                <?php
                    assort($ary);
                ?>
            </td>
        </tr>
        <tr>
            <td>Dscending Array</td>
            <td>
                <?php
                    dssort($ary);
                ?>
            </td>
        </tr>
        <tr>
            <td>Maximum Array</td>
            <td>
                <?php
                     maxi($ary);
                ?>
            </td>
        </tr>
        <tr>
            <td>Minimum Array</td>
            <td>
                <?php
                    mini($ary);
                ?>
            </td>
        </tr>
    </table>
</body>
</html>