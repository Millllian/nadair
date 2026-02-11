<?php
session_start();

$message = '';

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
    $sql = "SELECT imageURL FROM nadairImages WHERE tourImageID = '$image'";
    $result = $conn->query($sql);

    if (!$result) {
        return null;
    }
    $row = $result->fetch_assoc();
    return $row['imageURL'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'login') {

        $userName = $_POST['username'];
        $password = $_POST['password'];

        if ($userName === '' || $password === '') {
            $message = "Please enter your username and password.";
        } else {
            $sql = "SELECT nadairPassword, fullName, actualAdmin FROM nadairUsers WHERE userName = ?";
            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $userName);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result($stmt, $storedPassword, $fullName, $actualAdmin);

                if (mysqli_stmt_fetch($stmt)) {
                    if ($password === $storedPassword) {
                        $_SESSION['username'] = $userName;
                        $_SESSION['fullName'] = $fullName;
                        $_SESSION['actualAdmin'] = (int)$actualAdmin;
                    } else {
                        $message = "Sorry, wrong password.";
                    }
                } else {
                    $message = "This username does not exist.";
                }
                mysqli_stmt_close($stmt);
            } else {
                $message = "Error preparing login query: " . mysqli_error($conn);
            }
        }

    } elseif ($action === 'addTour') {

        $tourName= $_POST['tourname'];
        $tourLength= $_POST['tourlength'];
        $tourCost= $_POST['tourcost'];
        $tourDesc= $_POST['tourdesc'];
        $tourDate= $_POST['tourdate'];
        $groupSize= $_POST['groupsize'];
        $transport= $_POST['transport'];
        $imageURL= $_POST['imageURL'];
        $imageAlt= $_POST['imageAlt'];

        if ($tourName === '' || $tourLength === '' || $tourCost === '' ||
                $tourDesc === '' || $tourDate === '' || $groupSize === '' ||
                $transport === '' || $imageURL === '' || $imageAlt === ''
        ) {
            $message = "Please fill in all fields.";
        } else {
            $imgSql = "INSERT INTO nadairImages (imageURL, altText)
                    VALUES (?, ?)";
            $imgStmt = mysqli_prepare($conn, $imgSql);

            if ($imgStmt) {
                mysqli_stmt_bind_param($imgStmt, "ss", $imageURL, $imageAlt);

                if (mysqli_stmt_execute($imgStmt)) {
                    $imageID = mysqli_insert_id($conn);
                } else {
                    $message = "Error inserting image: " . mysqli_error($conn);
                }
                mysqli_stmt_close($imgStmt);
            } else {
                $message = "Error preparing image query: " . mysqli_error($conn);
            }

            if ($message === '') {
                $tourSql = "INSERT INTO tours
                         (tourName, tourLength, tourCost, tourDescription,
                          tourDate, tourImageID, groupSize, transport)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $tourStmt = mysqli_prepare($conn, $tourSql);

                if ($tourStmt) {
                    mysqli_stmt_bind_param(
                            $tourStmt,
                            "sidssiss",
                            $tourName,
                            $tourLength,
                            $tourCost,
                            $tourDesc,
                            $tourDate,
                            $imageID,
                            $groupSize,
                            $transport
                    );

                    if (mysqli_stmt_execute($tourStmt)) {
                        $message = "Tour and image added successfully!";
                    } else {
                        $message = "Error inserting tour: " . mysqli_error($conn);
                    }
                    mysqli_stmt_close($tourStmt);
                } else {
                    $message = "Error preparing tour query: " . mysqli_error($conn);
                }
            }
        }
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Page</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="account.css?v=<?php echo time(); ?>">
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
            <div class="accountWrapper">
                <div class="accountBox">


                    <?php if (!empty($message)): ?>
                        <div class="formMessage">
                        <?php echo htmlspecialchars($message); ?>
                        </div>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['username'])): ?>

                        <h2>You’re Logged In!</h2>
                            <p>Welcome, <?php echo htmlspecialchars($_SESSION['fullName']); ?>.</p>

                        <form action="logout.php" method="post">
                            <button type="submit" class="logoutButton">Logout</button>
                        </form>


                <?php else: ?>
                    <h2>Login</h2>
                    <form action="account.php" method="post">
                        <input type="hidden" name="action" value="login">

                        <br>
                        <label for="username">Username</label><br>
                        <input type="text" id="username" name="username"><br>
                        <br>
                        <label for="password">Password</label><br>
                        <input type="password" id="password" name="password"><br>
                        <br>
                        <input type="submit" value="Login">
                    </form>
                    <br>
                    <a  class="signIn" href="SignUp.php">Sign Up</a>
                <br>

                    <?php endif; ?>

                </div>


                <?php if (isset($_SESSION['username']) && !empty($_SESSION['actualAdmin']) && $_SESSION['actualAdmin'] == 1): ?>
                <div class="adminBox">
                    <h2>Admin Box</h2>

                    <div class="adminWrapper">
                        <div class="addTourMain">
                            <h2>Add Tour</h2>
                            <form action="account.php" method="post">
                                <input type="hidden" name="action" value="addTour">

                                <label for="tourname">Tour Location</label><br>
                                <input type="text" id="tourname" name="tourname" required><br>
                                <br>
                                <label for="tourlength">Tour Length (Days)</label><br>
                                <input type="number" id="tourlength" name="tourlength" required><br>
                                <br>
                                <label for="tourcost">Tour Cost</label><br>
                                <input type="number" id="tourcost" name="tourcost" required><br>
                                <br>
                                <label for="tourdate">Tour Description</label><br>
                                <input type="date" id="tourdate" name="tourdate"><br>
                                <br>
                                <label for="tourdesc">Tour Description</label><br>
                                <label>
                                    <textarea name="tourdesc" rows="10" cols="30"></textarea>
                                </label><br>
                                <br>
                                <label for="groupsize">Group Size</label><br>
                                <input type="number" id="groupsize" name="groupsize"><br>
                                <br>
                                <label for="transport">Transport</label><br>
                                <select id="transport" name="transport">
                                    <option value="Coach">Coach</option>
                                    <option value="Premium">Premium</option>
                                    <option value="FirstClass">First Class</option>
                                </select>

                                <h2>Images</h2>

                                <label for="imageURL">Image URL</label><br>
                                <input type="text" id="imageURL" name="imageURL" required><br>
                                <br
                                <label for="imageAlt">Alt name</label><br>
                                <input type="text" id="imageAlt" name="imageAlt"><br>
                                <br>
                                <input type="submit" value="Submit">
                            </form>
                        </div>

                        <div class="editTourSecond">
                            <?php
                            $query = "SELECT * FROM tours";

                            if ($result = mysqli_query($conn, $query)) {

                                while ($row = mysqli_fetch_assoc($result)) {
                                    $tourname = $row["tourName"];
                                    $tourimage = getImage($row["tourImageID"]);

                                    echo '<div class="editBox" style="background-image: url(\''.$tourimage.'\')">';
                                        echo '<h2>'.$tourname.'</h2>';
                                    echo '<a class="editTourButton" href="editTour.php?id=' . (int)$row["tourId"] . '">Edit</a>';

                                    echo '<a class="deleteButton" href="deleteTour.php?id='.$row["tourId"].'">Delete</a>';

                                    echo '</div>';
                                }
                            }
                            mysqli_close($conn);
                            ?>
                        </div>
                    </div>

                </div>
            <?php endif; ?>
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