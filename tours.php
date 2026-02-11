<?php
session_start();

$servername = "devweb2025.cis.strath.ac.uk";
$username = "pjb23142";
$password = "ieDohth2laiH";
$dbname = $username;

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getImage($image) {
    global $conn;
    $sql= "SELECT imageURL FROM nadairImages WHERE tourImageID = '$image'";
    $result= $conn->query($sql);

    if (!$result) {
        return null;
    }
    $row= $result->fetch_assoc();
    return $row['imageURL'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tours Page</title>
    <link rel="stylesheet" href="tours.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="icon" type="image/x-icon" href="https://cdn-icons-png.flaticon.com/512/9309/9309055.png">

</head>
<body>

<div class="headerBox">
    <header>


        <div class="LogoBox">

            <img src="https://cdn-icons-png.flaticon.com/512/9309/9309055.png" alt="Logo.png">

        </div>

        <a href="index.php">
            <button type="button">Home</button>
        </a>
        <a href="tours.php">
            <button type="button">Tours</button>
        </a>
        <a href="basket.php">
            <button type="button">Basket</button>
        </a>

        <a href="account.php">
            <button class="profileButton">
                <img class="profileImage"  src="https://cdn-icons-png.flaticon.com/512/6522/6522516.png" alt="profileImage.png0">
            </button>
        </a>
    </header>

<div class="mainBox">
    <div class="mainContentBox">
        <?php

        $query = "SELECT * FROM tours";

        if ($result = mysqli_query($conn, $query)) {

            while ($row = mysqli_fetch_assoc($result)) {
                $tourname= $row["tourName"];
                $tourlength= $row["tourLength"];
                $tourcost= $row["tourCost"];
                $tourimage= getImage($row["tourImageID"]);
                $tourdescription= $row["tourDescription"];
                $tourdate= $row["tourDate"];
                $groupsize= $row["groupSize"];
                $transport= $row["transport"];

                echo '<div class="toursBox" style="background-image: url(\''.$tourimage.'\')">';

                echo '<div class="tourInfo">';
                echo '<p>'.$tourdate.'</p>';
                echo '<p>'.$tourlength.' Days</p>';
                echo '<p> Group Size:'.$groupsize.'</p>';
                echo '<p>'.$transport.'</p>';
                echo '</div>';

                echo '<div class="tourTitle"> <h1>'.$tourname.'</h1> </div>';

                    echo '<div class="tourBottomSection">';

                echo '<div class="toursBoxInner">';
                echo $tourdescription.'<br>';
                echo '</div>';

                echo '<div class="salesBox">';
                echo '<h2>£'.$tourcost.'</h2>';
                echo '<form method="post" action="basket.php">';
                echo '<input type="hidden" name="tourId" value="'.(int)$row["tourId"].'">';
                echo '<button type="submit" name="addBasket"><span>Add To Basket</span></button>';
                echo '</form>';
                echo '</div>';

                echo '</div>';
                echo '</div>';
            }
        }
        ?>
    </div>
</div>
</body>

<footer>

    <div class="leftSection">
        <p>Nàdair Tours Official Website</p>
        <p>© 2025 Nàdair Tours</p>
    </div>

    <Div class="rightSection">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="tours.php">Tours</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="sustainability.php">Sustainability</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </Div>

</footer>

</html>