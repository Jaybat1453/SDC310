<?php

require_once('../Controller/products_controller.php');

$products = get_products();

?>

<html>

<head>
    <title>Week 4 PA Jayden Batista</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <h2>Product List</h2>

    <table border="1">

        <tr>
            <th>Product Number</th>
            <th>Name</th>
            <th>Type</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($products)) { ?>

            <tr>
                <td><?php echo $row['ProductionNo']; ?></td>
                <td><?php echo htmlspecialchars($row['Name']); ?></td>
                <td><?php echo htmlspecialchars($row['Type']); ?></td>
            </tr>

        <?php } ?>

    </table>

</body>

</html>
