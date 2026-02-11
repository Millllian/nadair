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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullName = $_POST['fullname'];
    $userName = $_POST['username'];
    $password = $_POST['password'];

    if ($fullName === '' || $userName === '' || $password === '') {
        $message = "Please fill in all fields.";
    } else {

        $checkSql  = "SELECT nadairUserID FROM nadairUsers WHERE userName = ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);

        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, "s", $userName);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);

            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                $message = "These details already exist, please log in.";
            } else {
                $insertSql  = "INSERT INTO nadairUsers (fullName, userName, nadairPassword)
                               VALUES (?, ?, ?)";
                $insertStmt = mysqli_prepare($conn, $insertSql);

                if ($insertStmt) {
                    mysqli_stmt_bind_param($insertStmt, "sss",
                        $fullName,
                        $userName,
                        $password
                    );

                    if (mysqli_stmt_execute($insertStmt)) {
                        $_SESSION['username'] = $userName;
                        $_SESSION['fullName'] = $fullName;
                        $_SESSION['password'] = $password;
                        header("Location: account.php");
                        exit;
                    } else {
                        $message = "Error inserting new user: " . mysqli_error($conn);
                    }
                    mysqli_stmt_close($insertStmt);
                } else {
                    $message = "Error with INSERT query: " . mysqli_error($conn);
                }
            }
            mysqli_stmt_close($checkStmt);
        } else {
            $message = "Error with CHECK query: " . mysqli_error($conn);
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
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
                    <h2>Sign Up</h2>
                    <form action="SignUp.php" method="post">
                        <input type="hidden" name="action" value="signup">

                        <label for="fullname">Full Name</label><br>
                        <input type="text" id="fullname" name="fullname"><br>
                        <br>
                        <label for="username">Username</label><br>
                        <input type="text" id="username" name="username"><br>
                        <br>
                        <label for="password">Password</label><br>
                        <input type="password" id="password" name="password"><br>
                        <br>
                        <input type="submit" value="Sign Up">
                    </form>
                    <br>
                    <a  class="signIn" href="account.php">Login</a>
                    <br>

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