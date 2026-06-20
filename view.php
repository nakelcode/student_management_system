<?php
require_once "config.php";
?>

<?php
$query = "SELECT * FROM students";
$stmt = $db->prepare($query);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
// print_r($employees);

$total_students = count($students);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <style>
        body{
            background-color: blue;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: sans-serif;
        }
        .container{
            background-color: white;
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
        }
        table{
            width: 100%;
            margin-top: 10px;
        }
        th{
            font-weight: 600;
            text-transform: uppercase;
            font-size: 18px;
            letter-spacing: 0.4px;
        }
        td{
            padding: 12px;
            border-bottom: 1px solid black;
            font-size: 17px;
        }
        .links{
            display: flex;
            gap: 6px;
            margin-top: 10px;
        }
        .update{
            background-color: green;
            text-decoration: none;
            color: white;
            border: none;
            text-align: center;
            width: 100%;
            padding: 8px;
            font-size: 14px;
        }
        .delete{
            background-color: red;
            color: white;
            text-decoration: none;
            border: none;
            text-align: center;
            width: 100%;
            padding: 8px;
            font-size: 14px;
        }
        .home{
            display: block;
            background-color:blue;
            color: white;
            text-decoration: none;
            border: none;
            text-align: center;
            width: 100%;
            padding-top: 8px;
            padding-bottom: 8px;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if($total_students > 0){?>
        <table>
            <thead>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Age</th>
                <th>Course</th>
                <th>Joined</th>
            </thead>
            <tbody>
                <?php foreach($students as $student){ ?>
                <tr>
                    <td><?php echo $student['firstname']; ?></td>
                    <td><?php echo $student['lastname']; ?></td>
                    <td><?php echo $student['age']; ?></td>
                    <td><?php echo $student['course']; ?></td>
                    <td><?php echo $student['created_at']; ?></td>
                    
                </tr>
                <?php }?>
            </tbody>
        </table>
        <?php }?>

        <div style="text-align: center;margin-top: 20px;"><?php echo $total_students?> student<?php if($total_students > 1){echo 's';}?> in total.</div>


        <div class="links">
            <a href="update.php" class="update">Update Student Course</a>
            <a href="delete.php" class="delete">Delete Student Info</a>
        </div>

        <div>
            <a class="home" href="management.php">Add Student</a>
        </div>
    </div>
</body>
</html>