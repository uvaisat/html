<html>
<head>
<style>
body{
font-family: Arial;
background: #eaf2f8;
}div{
background: white;
width: 350px;
margin: 30px auto;
padding: 15px;
border: 1px solid #aaa;
}b{
color: #2471a3;
}
</style>
</head>
<body>
<div>
<?php
$students = array("Shahan", "Navaneeth", "Arjun", "Shameel", "Anzil");
echo "<b>Original Array:</b><br>";
print_r($students);
asort($students);
echo "<br><br><b>Ascending Order:</b><br>";
print_r($students);
arsort($students);
echo "<br><br><b>Descending Order:</b><br>";
print_r($students);
?>
</div>
</body>
</html>