<?php
    session_start();
    include './includes/connect.php';

    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $error_message ='';

    $sql = "SELECT *, (price * qty) AS TOTAL FROM books";
    if (!empty($search)){
        $search = $conn->real_escape_string($search);
        $sql .= " WHERE isbn LIKE '%$search%'";
        $result = $conn->query($sql);

        if ($result->num_rows === 0){
            $error_message = "No books found";
        }
    } else {
        $result = $conn->query($sql);
    }   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Book List</title>
</head>
<body>
    <div style="text-align: right; margin-bottom: 20px; width: 90%;">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | </span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a> | 
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
    <form method="GET">
        <h2>Search Book</h2>
        <input type="text" name="search" placeholder="Enter ISBN" value="<?= htmlspecialchars($search)?>">
        <button type="submit">Search</button>
    </form>
    <?php if(!empty($search)): ?>
        <div style="color: red; margin:10px 0;">
            <?= $error_message ?>
        </div>
    <?php endif; ?>
    <a href="pages/add_book.php">Add Book</a>
    <h2>Book List</h2>
    <table border="1">
        <tr>
            <th>ISBN</th>
            <th>Title</th>
            <th>Copyright</th>
            <th>Edition</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['isbn']?></td>
            <td><?= $row['title']?></td>
            <td><?= $row['copyright']?></td>
            <td><?= $row['edition']?></td>
            <td><?= $row['price']?></td>
            <td><?= $row['qty']?></td>
            <td><?= $row['TOTAL']?></td>
            <td>
                <?php if(!empty($search)): ?>
                    <a href="pages/edit_book.php?id=<?= $row['isbn']?>">Edit</a>
                    <a href="pages/delete_book.php?id=<?= $row['isbn']?>">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>