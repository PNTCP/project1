<?php
    $serverName = 'localhost';
    $userName = 'root';
    $userPassword = '';
    $dbname = 'seafood';

    try{
        $conn = new PDO(
            "mysql:host$serverName;dbname=$dbname;charset=UTF8",
            $userName,
            $userPassword
        );

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo 'connect suc';
    } catch (PDOException $e) {
        echo 'Try Again' . $e->getMessage();
    }

?>