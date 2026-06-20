<?php
require_once "config.php";
?>
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $firstName = $_POST["first_name"];
    $lastName = $_POST["last_name"];
    $age = $_POST["age"];
    $course = $_POST["course"];

    if($firstName == "" OR $lastName == "" OR $age == "" OR $course == ""){
        echo "All fields are required <br>";
    }else{
        try{
            $sql = "DELETE FROM students WHERE firstname = :firstname AND lastname = :lastname AND age = :age AND course = :course"; 
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':firstname', $firstName);
            $stmt->bindParam(':lastname', $lastName);
            $stmt->bindParam(':age', $age);
            $stmt->bindParam(':course', $course);
            $stmt->execute();

            if($stmt->rowCount() > 0){
                echo "Deleted Successfully";
            } else{
                echo "Record not found";
            }

        } catch(PDOException $e){
            die("Query Failed: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete A Student</title>

    <style>
        body{
            background-color: red;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: sans-serif;
        }
        .container{
            background-color: white;
            padding: 20px;
        }
        label{
            font-size: 18px;
        }
        input{
            width: 100%;
            padding: 7px;
            font-size: 18px;
            font-weight: 500;
            box-sizing: border-box;
        }
        button{
            width: 100%;
            background-color: red;
            border: 0;
            padding: 8px;
            color: white;
            font-weight: 600;
        }
        button:hover{
            opacity: 0.7;
        }
        .links{
            display: flex;
            gap: 6px;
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
        .home{
            background-color: blue;
            color: white;
            text-decoration: none;
            text-align: center;
            width: 100%;
            padding: 8px;
            font-size: 14px;
        }
        .view{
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
        <h1>Delete A Student</h1>
        
        <form action="" method="POST">
            <label>First Name</label> <br>
            <input type="text" name="first_name"> <br> <br>

            <label>Last Name</label> <br>
            <input type="text" name="last_name"> <br> <br>

            <label>Age</label> <br>
            <input type="number" name="age"> <br> <br>

            <label>Course</label> <br>
            <input type="text" name="course"> <br> <br> <br>

            <button type="submit" name="submit">Delete</button>

        </form> <br> <br>

        <div class="links">
            <a href="update.php" class="update">Update Student Course</a>
            <a href="management.php" class="home">Add Student</a>
        </div>

        <div>
            <a class="view" href="view.php">View Table</a>
        </div>
    </div>
    
</body>
</html>