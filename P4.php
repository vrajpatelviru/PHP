<?php
date_default_timezone_set('Asia/kolkata');

echo 'current date & time='.date('d/m/y h:i:s');

echo '<br><h2>Current Date in diffrent formate</h2>';
echo '<br>Current date='.date('d/m/Y');
echo '<br>current date in dd/mm/yyy='.date('d/m/Y');
echo '<br>current date in dd mon yyyy='.date('d/M/Y');
echo '<br>current date in day,dd mon yyyy='.date('D,d/M/Y');
echo '<br>current date in day,dd month YYYY='.date('D,d/F/Y')
?>