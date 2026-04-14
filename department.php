<?php
$host="localhost"; $user="root"; $pass="";
$db_name = "Company_DB";

$conn=new mysqli($host,$user,$pass);
if($conn->connect_error){ die("Connection failed"); }

$conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`");
$conn->select_db($db_name);

$conn->query("CREATE TABLE IF NOT EXISTS departments(
id INT AUTO_INCREMENT PRIMARY KEY,
department_name VARCHAR(100) NOT NULL,
description TEXT
)");

$id=""; $department_name=""; $description=""; $edit_mode=false;

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM departments WHERE id=".$_GET['delete']);
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

if(isset($_GET['edit'])){
    $res=$conn->query("SELECT * FROM departments WHERE id=".$_GET['edit']);
    if($res->num_rows>0){
        $row=$res->fetch_assoc();
        $id=$row['id'];
        $department_name=$row['department_name'];
        $description=$row['description'];
        $edit_mode=true;
    }
}

if(isset($_POST['save'])){
    $name=$conn->real_escape_string($_POST['department_name']);
    $desc=$conn->real_escape_string($_POST['description']);

    $conn->query("INSERT INTO departments(department_name,description)
    VALUES('$name','$desc')");
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

if(isset($_POST['update'])){
    $id=(int)$_POST['id'];
    $name=$conn->real_escape_string($_POST['department_name']);
    $desc=$conn->real_escape_string($_POST['description']);

    $conn->query("UPDATE departments SET 
    department_name='$name',
    description='$desc'
    WHERE id=$id");
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

$result=$conn->query("SELECT * FROM departments ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head><title>Department</title></head>
<body>

<h2>Department Registration</h2>

<form method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">

Department Name:<br>
<input type="text" name="department_name" required value="<?php echo $department_name; ?>"><br><br>

Description:<br>
<textarea name="description"><?php echo $description; ?></textarea><br><br>

<?php if($edit_mode){ ?>
<button name="update">Update</button>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>">Cancel</a>
<?php } else { ?>
<button name="save">Save</button>
<?php } ?>
</form>

<hr>

<h2>Department List</h2>

<table border="1" cellpadding="10" width="100%">
<tr>
<th>ID</th><th>Name</th><th>Description</th><th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['department_name']; ?></td>
<td><?php echo $row['description']; ?></td>
<td>
<a href="?edit=<?php echo $row['id']; ?>">Update</a> |
<a href="?delete=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.html">Back to Main Menu</a>

</body>
</html>