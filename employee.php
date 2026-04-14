<?php
$host="localhost"; 
$user="root"; 
$pass="";
$db_name = "Company_DB";

$conn=new mysqli($host,$user,$pass);
if($conn->connect_error){ die("Connection failed"); }

$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`");
$conn->select_db($db_name);

$conn->query("CREATE TABLE IF NOT EXISTS departments(
id INT AUTO_INCREMENT PRIMARY KEY,
department_name VARCHAR(100),
description TEXT
)");

$conn->query("CREATE TABLE IF NOT EXISTS employees(
id INT AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(100),
lastname VARCHAR(100),
gender VARCHAR(20),
department_id INT
)");

$check = $conn->query("SHOW COLUMNS FROM employees LIKE 'gender'");
if($check->num_rows == 0){
    $conn->query("ALTER TABLE employees ADD gender VARCHAR(20)");
}

$id=""; $firstname=""; $lastname=""; $gender=""; $department_id=""; $edit_mode=false;

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM employees WHERE id=".$_GET['delete']);
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

if(isset($_GET['edit'])){
    $res=$conn->query("SELECT * FROM employees WHERE id=".$_GET['edit']);
    $row=$res->fetch_assoc();
    $id=$row['id'];
    $firstname=$row['firstname'];
    $lastname=$row['lastname'];
    $gender=$row['gender'];
    $department_id=$row['department_id'];
    $edit_mode=true;
}

if(isset($_POST['save'])){
    $conn->query("INSERT INTO employees(firstname,lastname,gender,department_id)
    VALUES('".$_POST['firstname']."','".$_POST['lastname']."',
    '".$_POST['gender']."',".$_POST['department_id'].")");
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

if(isset($_POST['update'])){
    $conn->query("UPDATE employees SET 
    firstname='".$_POST['firstname']."',
    lastname='".$_POST['lastname']."',
    gender='".$_POST['gender']."',
    department_id=".$_POST['department_id']."
    WHERE id=".$_POST['id']);
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

$search="";
if(isset($_GET['search'])){
    $search=$conn->real_escape_string($_GET['search']);
    $result=$conn->query("
    SELECT employees.*, departments.department_name
    FROM employees
    INNER JOIN departments ON employees.department_id=departments.id
    WHERE firstname LIKE '%$search%' OR lastname LIKE '%$search%' OR departments.department_name LIKE '%$search%'
    ");
}else{
    $result=$conn->query("
    SELECT employees.*, departments.department_name
    FROM employees
    INNER JOIN departments ON employees.department_id=departments.id
    ");
}

$departments=$conn->query("SELECT * FROM departments");
?>

<!DOCTYPE html>
<html>
<head><title>Employee</title></head>
<body>

<h2>Employee Registration</h2>

<form method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">

First Name:<br>
<input type="text" name="firstname" required value="<?php echo $firstname; ?>"><br><br>

Last Name:<br>
<input type="text" name="lastname" required value="<?php echo $lastname; ?>"><br><br>

Gender:<br>
<select name="gender" required>
<option value="">Select</option>
<option value="Male" <?php if($gender=="Male") echo "selected"; ?>>Male</option>
<option value="Female" <?php if($gender=="Female") echo "selected"; ?>>Female</option>
</select><br><br>

Department:<br>
<select name="department_id" required>
<option value="">Select</option>
<?php while($d=$departments->fetch_assoc()){ ?>
<option value="<?php echo $d['id']; ?>"><?php echo $d['department_name']; ?></option>
<?php } ?>
</select><br><br>

<?php if($edit_mode){ ?>
<button name="update">Update</button>
<?php } else { ?>
<button name="save">Save</button>
<?php } ?>
</form>

<hr>

<h2>Search</h2>

<form method="GET">
<input type="text" name="search" value="<?php echo $search; ?>">
<button>Search</button>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>"><button type="button">Reset</button></a>
</form>

<hr>

<table border="1" cellpadding="10" width="100%">
<tr>
<th>ID</th><th>First</th><th>Last</th><th>Gender</th><th>Department</th><th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['firstname']; ?></td>
<td><?php echo $row['lastname']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['department_name']; ?></td>
<td>
<a href="?edit=<?php echo $row['id']; ?>">Update</a> |
<a href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.html">Back</a>

</body>
</html>