<?php
    $fruit = array('apple','mango','banana');
   
    $student = array(
        'name'=> 'vraj',
        'age'=> 20,
        'class'=>'BCA',
        'city'=>'Anand'
    );
?>
<html>
<body>
    <table border=1>
        <tr>
            <td>
                Numeric array:
            </td>
            <td>
                <?php
                    $total =count($fruit);
                    $count = 0;
                    foreach($fruit as $a=>$values){
                        $count++;
                        echo "$values ";
                        if($count < $total) echo ', ';
                    }
                ?>
            </td>
        </tr>
        <tr>
            <td>
               associtative array:
            </td>
            <td>
                <?php
                    $total =count($student);
                    $count = 0;
                    foreach($student as $a=>$values){
                        $count++;
                        echo "<br>$a: $values ";
                        if($count < $total) echo ', ';
                    }
                ?>
            </td>
        </tr>
    </table>
</body>
</html>