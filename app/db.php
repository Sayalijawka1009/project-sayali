<?php
$host=getenv('DB_HOST')?:'mysql';
$db='employees';
$user=getenv('DB_USER')?:'root';
$pass=getenv('DB_PASSWORD')?:'password';
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){die("DB Connection Failed");}
?>