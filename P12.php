
<html>
<body>
    <form method='post'>
    <table border=1>
        <tr>
            <td>Enter string:</td>
            <td>
                <input type="text" name='str1'>
            </td>
        </tr>
        <tr>
            <td>Enter character you want to count:</td>
            <td>
                <input type="text" name='str2'>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <input type="submit" name="submit">
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <?php
                    if(isset($_POST['submit'])){
                        if(empty($_POST['str1']) || empty($_POST['str2'])){
                            echo 'enter string:';
                        }else{
                            $str1 = $_POST['str1'];
                            $str2 = $_POST['str2'];
                            $count = 0;
                            for($i=0;$i<strlen($str1);$i++){
                                if($str1[$i] == $str2){
                                    $count++;
                                }
                            }
                            echo "$str2 repeat $count times in $str1";
                        }
                    }
                ?>
            </td>
        </tr>
    </table>
                </form>
</body>
</html>