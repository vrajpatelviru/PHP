<?php
date_default_timezone_set('Asia/kolkata');

$currentDate = date('d-m-Y');

$todayDate = date('01-08-2025');

if($currentDate == $todayDate){
    echo "today's date matches the system's date.";
}else{
    echo "today's date not matches the system's date.";
}
?>