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

$loggedInUserId= null;
if (isset($_SESSION['username'])) {
    $uName= $_SESSION['username'];
    $userSql= "SELECT nadairUserID FROM nadairUsers WHERE userName = ?";
    if ($stmtUser= $conn->prepare($userSql)) {
        $stmtUser->bind_param("s", $uName);
        $stmtUser->execute();
        $stmtUser->bind_result($uid);
        if ($stmtUser->fetch()) {
            $loggedInUserId= (int)$uid;
        }
        $stmtUser->close();
    }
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

if (!isset($_SESSION['nadairBasket'])) {
    $_SESSION['nadairBasket']= [];
}

if ($_SERVER['REQUEST_METHOD']=== 'POST' && isset($_POST['clearBasket'])) {
    $_SESSION['nadairBasket']= [];
    header('Location: basket.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD']=== 'POST' && isset($_POST['addBasket'], $_POST['tourId'])) {
    $tourId = (int) $_POST['tourId'];

    if (!isset($_SESSION['nadairBasket'][$tourId])) {
        $_SESSION['nadairBasket'][$tourId]= 1;
    } else {
        $_SESSION['nadairBasket'][$tourId]++;
    }
    header('Location: basket.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD']=== 'POST' && isset($_POST['checkout'])) {

    if ($loggedInUserId=== null) {
        header('Location: account.php');
        exit;
    }

    if (!empty($_SESSION['nadairBasket'])) {
        $IDs= array_map('intval', array_keys($_SESSION['nadairBasket']));
        $idList = implode(',', $IDs);

        $basketTotal = 0.0;

        $sql    = "SELECT tourId, tourCost FROM tours WHERE tourId IN ($idList)";
        $result = mysqli_query($conn, $sql);

        $tourPrices = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $tourId= (int)$row['tourId'];
            $tourCost= (float)$row['tourCost'];
            $quantity= $_SESSION['nadairBasket'][$tourId];

            $tourPrices[$tourId] = $tourCost;
            $basketTotal        += $tourCost * $quantity;
        }
        mysqli_free_result($result);

        $insertSql= "INSERT INTO nadairOrders (tourID, nadairUserId, totalCost)
                      VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insertSql);

        foreach ($IDs as $tourId) {
            mysqli_stmt_bind_param(
                $stmt,
                "iid",
                $tourId,
                $loggedInUserId,
                $basketTotal
            );
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);

        $_SESSION['nadairBasket']= [];
    }
    header('Location: basket.php?checkedout=1');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Basket Page</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="basket.css?v=<?php echo time(); ?>">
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

            <div class="firstBasketBox">
                <?php
                if (empty($_SESSION['nadairBasket'])) {
                    echo '<div class="basketHolder"><h2>Your Basket Is Empty</h2></div>';
                } else {
                    $IDs= array_map('intval', array_keys($_SESSION['nadairBasket']));
                    $idList= implode(',', $IDs);
                    $sql= "SELECT * FROM tours WHERE tourId IN ($idList)";
                    $result= mysqli_query($conn, $sql);

                    while ($row= mysqli_fetch_assoc($result)) {
                        $tourId= (int)$row['tourId'];
                        $tourname= $row['tourName'];
                        $tourcost= (float)$row['tourCost'];
                        $tourimage= getImage($row['tourImageID']);
                        $quantity= $_SESSION['nadairBasket'][$tourId];

                        echo '<div class="basketHolder" style="background-image:url(\''.$tourimage.'\')">';
                        echo '<h3>'.$tourname.'</h3>';
                        echo '<p>£'.number_format($tourcost, 2).' x '.$quantity.'</p>';
                        echo '</div>';
                    }
                }
                ?>

            </div>

            <div class="secondBasketBox">
                <div class="orderTotal">
                    <div class="orderTotal">
                        <?php
                        $basketTotal = 0;
                        if (!empty($_SESSION['nadairBasket'])) {
                            $IDs= array_map('intval', array_keys($_SESSION['nadairBasket']));
                            $idList= implode(',', $IDs);

                            $sql= "SELECT * FROM tours WHERE tourId IN ($idList)";
                            $result= mysqli_query($conn, $sql);

                            echo '<div class="orderList">';

                            while ($row= mysqli_fetch_assoc($result)) {
                                $tourId= (int)$row['tourId'];
                                $tourname= $row['tourName'];
                                $tourcost= (float)$row['tourCost'];
                                $quantity= $_SESSION['nadairBasket'][$tourId];

                                $subtotal= $tourcost * $quantity;
                                $basketTotal += $subtotal;

                                echo "<p>$tourname x $quantity</p>";
                            }
                            echo '</div>';
                        }
                        ?>
                        <h3>Your Order Total Is:</h3>
                        <h2>£<?php echo number_format($basketTotal, 2); ?></h2>

                        <?php
                        if (isset($_GET['checkedout']) && $_GET['checkedout']== 1) {
                            echo '<div class="formMessage">Your order has been placed</div>';
                        }
                        ?>
                    </div>
                </div>

                <form method="post">
                    <button class="checkoutButton" type="submit" name="checkout">
                        <h2>Checkout</h2>
                    </button>
                </form>
                <form method="post" style="margin-top: 10px;">
                    <button class="clearButton" type="submit" name="clearBasket">
                        <h2>Clear Basket</h2>
                    </button>
                </form>
            </div>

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