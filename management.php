<?php

require_once("config.php");

?>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $firstName = $_POST["first_name"];
    $lastName = $_POST["last_name"];
    $age = $_POST["age"];
    $course = $_POST["course"];

    // Validation
    if($firstName == "" || $lastName == "" || $age == "" || $course == ""){
        echo "All fields are required <br>";
    }
    elseif($age < 20){
        echo "Age must be 20 and above <br>";
    }
    else{

        try{
            $sql = "INSERT INTO students(firstname, lastname, age, course) 
                    VALUES (:firstname, :lastname, :age, :course)";

            $stmt = $db->prepare($sql);

            $stmt->bindParam(':firstname', $firstName);
            $stmt->bindParam(':lastname', $lastName);
            $stmt->bindParam(':age', $age);
            $stmt->bindParam(':course', $course);

            $stmt->execute();

            echo "Registered Successfully";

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
    <title>Student Management System</title>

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
            background-color: blue;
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
        <h1>Student Management System</h1>
        <form action=" <?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">

            <label>First Name </label> <br>
            <input type="text" name="first_name"> <br> <br>

            <label>Last Name </label> <br>
            <input type="text" name="last_name"> <br> <br>

            <label>Age </label> <br>
            <input type="number" name="age"> <br> <br>

            <label>Course </label> <br>
            <input type="text" name="course"> <br> <br> <br>

            <button type="submit" name="submit">Register</button>

        </form> <br> <br>

        <div class="links">
            <a href="update.php" class="update">Update Student Course</a>
            <a href="delete.php" class="delete">Delete Student Info</a>
        </div>

        <div>
            <a class="view" href="view.php">View Table</a>
        </div>
    </div>
    
</body>
</html>