<?php
    include '../includes/connect.php';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $title = $_POST['title'];
        $copyright = $_POST['copyright'];
        $edition = $_POST['edition'];
        $price = $_POST['price'];
        $qty = $_POST['qty'];

        $sql = "INSERT INTO books (title, copyright, edition, price, qty)
                VALUES ('$title', '$copyright', '$edition', '$price', '$qty')";
        
        if ($conn->query($sql) === TRUE){
            echo "<script>
                         alert('New Book Added');
                         window.location.href = '../index.php';
                       </script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
    <title>Add Book</title>
</head>
<body>
    <h2>Add Book</h2>
    <form method="POST">
        <label>Title:</label><br><br>
        <input type="text" name="title" placeholder="Title" required><br><br>
        <label>Copyright:</label><br><br>
        <input type="number" name="copyright" placeholder="Copyright" required><br><br>
        <label>Edition:</label><br><br>
        <input type="text" name="edition" placeholder="Edition" required><br><br>
        <label>Price:</label><br><br>
        <input type="number" name="price" placeholder="Price" required><br><br>
        <label>Quantity:</label><br><br>
        <input type="number" name="qty" placeholder="Quantity" required><br><br>
        <button type="submit">Add Book</button>
    </form>
</body>
</html>