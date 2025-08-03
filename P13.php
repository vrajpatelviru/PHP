
<html>
<body>
<form method="post">
    <table border=2>
        <tr>
            <td>Enter number:</td>
            <td>
                <input type="number" name="num">
            </td>
        </tr>
        <tr>
            <td>
                <input type="submit" name="submit">
            </td>
        </tr>
        <tr>
            <td>
                <?php
                    if(isset($_POST['submit'])){
                        if(empty($_POST['num'])){
                            echo 'enter number';
                        }else{
                            $num =(int)$_POST['num'];
                            $odd = '';
                            $even = '';
                            for($i = 0;$i<$num+1;$i++){
                                if($i % 2 == 0){
                                    $even .= $i.", ";
                                }else{
                                    $odd .= $i.", ";
                                }
                            }
                            $even = trim($even, ", ");
                            $odd = trim($odd, ", ");
                            echo "even number: ".$even."<br>";
                            echo "odd nummber: ".$odd;
                        }
                    }
                ?>
            </td>
        </tr>
    </table>
</form>
</body>
</html>