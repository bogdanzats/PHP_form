<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohdan Zats</title>

    <style>
        form {
            display: flex;
            justify-content: center;
        }

        fieldset {
            border: 1px solid #ccc;
            padding: 15px;
        }

        legend{
            text-align: center;
        }

        .form-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        label {
            width: 240px;
            text-align: left;
        } 

        input[type="text"] {
            margin-right: 10px;
            padding: 4px;
        }

        .form-actions .sbm_btn{
            margin-left: 0; /* aligns with inputs */
        }

        .form-actions .del_btn{
            margin-left: 165px; /* aligns with inputs */
        }

        button {
            margin-right: 10px;
        }

        .message{
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php

        $hasError = false;

        $jmErr = $prErr = $emErr = $telErr = "";
        $fname = $lname = $email = $telefon = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST"){
            if (empty($_POST["fname"])) {
                $jmErr = "Je to povinné pole";
                $hasError = true;
            } elseif (!preg_match("/^[A-Z][a-zA-Z- ]*$/", $_POST["fname"])) {
                $jmErr = "Pouze znaky abecedy a mezeru, a zda první písmeno je velké.";
                $hasError = true;
            } else {
                $fname = $_POST["fname"];
            }       

            if (empty($_POST["lname"])) {
                $prErr = "Je to povinné pole";
                $hasError = true;
            } elseif (!preg_match("/^[A-Z][a-zA-Z- ]*$/", $_POST["fname"])) {
                $prErr = "Pouze znaky abecedy a mezeru, a zda první písmeno je velké.";
                $hasError = true;
            } else {
                $lname = $_POST["lname"];
            }

            if (empty($_POST["email"])) {
                $emErr = "Je to povinné pole";
                $hasError = true;
            } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                $emErr = "Chybně zadaný email, zkuste znovu";
                $hasError = true;
            } else {
                $email = $_POST["email"];
            }

            if (empty($_POST["telefon"])) {
                $telErr = "Je to povinné pole";
                $hasError = true;
            } elseif (!preg_match('/^\d{9}$/', $_POST["telefon"])){
                $telErr = "Telefon zadán ve špatném tvaru";
                $hasError = true;
            } else {
                $telefon = $_POST["telefon"];
            }

            if(!$hasError){
                $servername = "localhost";
                $username = "root";
                $password = "";
                $jm = $_POST['fname'];
                $pr = $_POST['lname'];
                $em = $_POST['email'];
                $tel = $_POST['telefon'];
                $message = "";

                // Create connection
                $conn = new mysqli($servername, $username, $password);
                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql_create_database = "CREATE DATABASE IF NOT EXISTS Firma";
                $conn->query($sql_create_database);

                $conn->select_db("Firma");

                $table_sql = "CREATE TABLE IF NOT EXISTS Zakaznici (
                    ID INT AUTO_INCREMENT PRIMARY KEY,
                    Jmeno VARCHAR(40) NOT NULL,
                    Prijmeni VARCHAR(40) NOT NULL,
                    Email VARCHAR(40) NOT NULL UNIQUE,
                    Telefon VARCHAR(10) NOT NULL
                )";
                $conn->query($table_sql);

                $sql_insert = "INSERT INTO Zakaznici (Jmeno, Prijmeni, Email, Telefon)
                VALUES ('$jm', '$pr', '$em', '$tel')";

                $sql_select = "SELECT ID, Jmeno, Prijmeni, Email, Telefon FROM Zakaznici";
                $result_select = mysqli_query($conn, $sql_select);

                if ($conn->query($sql_insert) === TRUE) {
                    if (mysqli_num_rows($result_select) > 0) {
                        $message = "User " . "<b>" . $fname . "</b>" . " " . "<b>" . $lname . "</b>" . " added succefully.";
                    } else {
                        echo "0 results";
                    };

                } else {
                    echo "Error: " . $sql_insert . "<br>" . $conn->error;
                }

                header("Location: " . $_SERVER['PHP_SELF']);
                exit();

                $conn->close();
            }
        }
    ?>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <fieldset>
            <legend>Zadej své osobní informace:</legend>

            <div class="form-row">
                <label for="fname">First name:</label>
                <input type="text" id="fname" name="fname" placeholder="<?php if (!empty($_POST['fname'])) echo $_POST['fname']; ?>">
                <span class="error"><?php echo $jmErr;?></span>
            </div>

            <div class="form-row">
                <label for="lname">Last name:</label>
                <input type="text" id="lname" name="lname" placeholder="<?php if (!empty($_POST['lname'])) echo $_POST['lname']; ?>">
                <span class="error"><?php echo $prErr;?></span>
            </div>

            <div class="form-row">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" size="40" placeholder="<?php if (!empty($_POST['email'])) echo $_POST['email']; ?>">
                <span class="error"><?php echo $emErr;?></span>
            </div>

            <div class="form-row">
                <label for="telefon">Telefon číslo +420:</label>
                <input type="text" id="telefon" name="telefon" size="40" placeholder="<?php if (!empty($_POST['telefon'])) echo $_POST['telefon']; ?>">
                <span class="error"><?php echo $telErr;?></span>
            </div>

            <div class="form-actions">
                <button type="submit" class="sbm_btn">Odeslat</button>  
                <button type="reset" class="del_btn">Smazat vše</button>
            </div>

            <div class="message"><?php echo $message ?? ''; ?></div>
        </fieldset>
    </form>
</body>
</html>