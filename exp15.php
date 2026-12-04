<html>
<head>
<style>
body{
font-family: Arial;
background: #eaf2f8;
}table{
border-collapse: collapse;
width: 500px;
margin: 30px auto;
background: white;
}th,td{
border: 1px solid gray;
padding: 10px;
text-align: center;
}th{
background: #3498db;color: white;
}h1{
color:blue;
}
</style>
</head>
<body>
<?php
echo "<h1><center>INDIAN PLAYERS LIST</center></h1>";
$players = array(
array("Rohit Sharma", "Batsman", 45),
array("Virat Kohli", "Batsman", 18),
array("MS Dhoni", "Wicket Keeper", 7),
array("Jasprit Bumrah", "Bowler", 93),
array("Hardik Pandya", "All Rounder", 33)
);
echo "<table>";
echo "<tr>
<th>Sl.No</th>
<th>Player Name</th>
<th>Role</th>
<th>Jersey No</th>
</tr>";
$i = 1;
foreach($players as $player){
echo "<tr>";
echo "<td>$i</td>";
echo "<td>$player[0]</td>";
echo "<td>$player[1]</td>";
echo "<td>$player[2]</td>";
echo "</tr>";
$i++;
}
echo "</table>";
?>
</body>
</html>
