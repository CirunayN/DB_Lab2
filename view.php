<?php
$host="localhost"; $user="root"; $pass="";
$db_name="Company_DB";

$conn=new mysqli($host,$user,$pass);

// FIXED DB
$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`");
$conn->select_db($db_name);

// SEARCH
$search="";
if(isset($_GET['search'])){
    $search=$conn->real_escape_string($_GET['search']);

    $result=$conn->query("
    SELECT employees.*, departments.department_name, departments.description
    FROM employees
    INNER JOIN departments ON employees.department_id=departments.id
    WHERE employees.firstname LIKE '%$search%' 
       OR employees.lastname LIKE '%$search%'
       OR departments.department_name LIKE '%$search%'
    ");
}else{
    $result=$conn->query("
    SELECT employees.*, departments.department_name, departments.description
    FROM employees
    INNER JOIN departments ON employees.department_id=departments.id
    ");
}
?>

<!DOCTYPE html>
<html>
<head><title>View</title></head>
<body>

<h2>Complete Employee Report</h2>

<form method="GET">
<input type="text" name="search" value="<?php echo $search; ?>">
<button>Search</button>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>"><button type="button">Reset</button></a>
</form>

<br>

<table border="1" cellpadding="10" width="100%">
<tr>
<th>ID</th><th>First</th><th>Last</th><th>Gender</th><th>Department</th><th>Description</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['firstname']; ?></td>
<td><?php echo $row['lastname']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['department_name']; ?></td>
<td><?php echo $row['description']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.html">Back</a>

</body>
</html>