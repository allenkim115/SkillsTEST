<?php
    include './includes/connect.php';

    $search = isset($_GET['search']) ? $_GET['search']: '';
    $error_message = '';

    $sql = "SELECT * (price * qty) AS TOTAL FROM books";
    if(!empty($search)){
        $search = $conn->real_escape_string($search);
        $sql .= "WHERE isbn LIKE '%$search%'";
        $result = $conn->query($sql);

        if ($result->num_rows === 0){
            $error_message = "No books found";
        }
    } else {
        $result = $conn->query($sql);
    }
?>