<?php
    include '../includes/connect.php';

    $id = $_GET['id'];

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $title = $_POST['title'];
        $copyright = $_POST['copyright'];
        $edition = $_POST['edition'];
        $price = $_POST['price'];
        $qty = $_POST['qty'];

        $sql = "UPDATE books SET title = '$title', copyright = '$copyright', edition = '$edition'
                , price = '$price', qty = '$qty' WHERE isbn = $id";
        $conn->query($sql);

        echo "<script>
                         alert('Book updated successfully');
                         window.location.href = '../index.php';
                       </script>";
    }
    $result = $conn->query("SELECT *, (price * qty) AS total FROM books WHERE isbn = $id");
    $row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Edit Book</title>
</head>
<body>
    <h2>Edit Book</h2>
    <form method="POST">
        <label>Title:</label><br><br>
        <input type="text" name="title" value="<?= $row['title'] ?>" required><br><br>
        <label>Copyright:</label><br><br>
        <input type="number" name="copyright" value="<?= $row['copyright'] ?>"required><br><br>
        <label>Edition:</label><br><br>
        <input type="text" name="edition" value="<?= $row['edition'] ?>" required><br><br>
        <label>Price:</label><br><br>
        <input type="number" name="price" value="<?= $row['price'] ?>" required><br><br>
        <label>Quantity:</label><br><br>
        <input type="number" name="qty" value="<?= $row['qty'] ?>" required><br><br>
        <button type="submit">Update Book</button>
    </form>
</body>
</html>