<?php 
    require_once __DIR__ ."/database.php";
    
    
    $query = "SELECT * FROM students";

    //implement query and get result
    $result = mysqli_query($connection, $query);

    //declare students array
    $students = [];

    //check if any student is returned from the database
    if( mysqli_num_rows($result) > 0 ) {
        //fetch all students and store them in the students array
        $students = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    echo"<pre>";
    print_r($students);
    echo"</pre>";
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>

    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
        }
    </style>


</head>
<body>
   <h1>Students</h1> 

   <table>

   <tr>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Matricule</th>
    <th>Email</th>
    
   </tr>

   <?php foreach($students as $student): ?>
    <tr>
        <td><?= $student['firstname']?></td>
        <td><?= $student['lastname'] ?></td>
        <td><?= $student['matricule'] ?></td>
        <td><?= $student['email'] ?></td>
    </tr>
   <?php endforeach ?>
   </table>
</body>
</html>