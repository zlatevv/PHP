<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Product Catalog</h2>

    <form method="post" action="add.php">
        <input type="text" name="name" placeholder="Product name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button>Add</button>
    </form>

    <hr>

    <?php
    $res = $conn->query("SELECT * FROM products");
    while ($row = $res->fetch_assoc()):
    ?>
        <div class="product">
            <span><?php echo $row["name"]; ?></span> – <?php echo $row["price"]; ?> lv
            <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
