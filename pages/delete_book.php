<?php
    include '../includes/connect.php';

    $id = $_GET['id'];

    $sql = "DELETE FROM books WHERE isbn = $id";
    $result = $conn->query($sql);

    echo "<script>
             alert('Book deleted successfully');
            window.location.href = '../index.php';
          </script>";
?>