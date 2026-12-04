<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "Lim Mui Guek";
        $matric = "AI250215";
        $course = "Bachelor of Computer Science (Web Technology) with Honours";
        $year = "Year 2";
        $address = "Kolej Kediaman Taman Universiti, UTHM, Parit Raja, Batu Pahat, Johor";
    ?>
    <table border="1" cellpadding="8">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td> 
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo $matric; ?></td> 
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td> 
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo $year; ?></td> 
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td> 
        </tr>
    </table>
</body>
</html>