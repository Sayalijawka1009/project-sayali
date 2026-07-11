<?php
include 'db.php';
$conn->query("CREATE TABLE IF NOT EXISTS employee(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100))");
if(isset($_POST['name'])){$n=$conn->real_escape_string($_POST['name']);$conn->query("INSERT INTO employee(name) VALUES('$n')");}
$r=$conn->query("SELECT * FROM employee");
?><html><body><h2>Employee App</h2><form method=post><input name=name><button>Add</button></form><ul><?php while($x=$r->fetch_assoc()){echo "<li>{$x['id']} - {$x['name']}</li>";} ?></ul></body></html>