<?php
session_start();

$servername = "devweb2025.cis.strath.ac.uk";
$username   = "pjb23142";
$password   = "ieDohth2laiH";
$dbname     = $username;

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tourId  = (int)$_POST['tourId'];
    $imageId = (int)$_POST['imageId'];

    $tourName= $_POST['tourname'];
    $tourLength= $_POST['tourlength'];
    $tourCost= $_POST['tourcost'];
    $tourDesc= $_POST['tourdesc'];
    $tourDate= $_POST['tourdate'];
    $groupSize= $_POST['groupsize'];
    $transport= $_POST['transport'];
    $imageURL= $_POST['imageURL'];
    $imageAlt= $_POST['imageAlt'];

    $tourSql = "UPDATE tours
                   SET tourName = ?,
                       tourLength = ?,
                       tourCost = ?,
                       tourDescription = ?,
                       tourDate = ?,
                       groupSize = ?,
                       transport = ?
                 WHERE tourId = ?";
    $tourStmt = $conn->prepare($tourSql);
    if (!$tourStmt) {
        die("Error preparing tour update: " . $conn->error);
    }
    $tourStmt->bind_param(
        "sidssisi",
        $tourName,
        $tourLength,
        $tourCost,
        $tourDesc,
        $tourDate,
        $groupSize,
        $transport,
        $tourId
    );
    $tourStmt->execute();
    $tourStmt->close();

    $imgSql = "UPDATE nadairImages
                  SET imageURL = ?, altText = ?
                WHERE tourImageID = ?";
    $imgStmt = $conn->prepare($imgSql);
    if (!$imgStmt) {
        die("Error preparing image update: " . $conn->error);
    }
    $imgStmt->bind_param("ssi", $imageURL, $imageAlt, $imageId);
    $imgStmt->execute();
    $imgStmt->close();

    header("Location: account.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("No tour selected.");
}

$tourId = (int)$_GET['id'];

$sql = "SELECT t.tourName,
               t.tourLength,
               t.tourCost,
               t.tourDescription,
               t.tourDate,
               t.groupSize,
               t.transport,
               i.tourImageID,
               i.imageURL,
               i.altText
        FROM tours t
        LEFT JOIN nadairImages i ON t.tourImageID = i.tourImageID
        WHERE t.tourId = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error preparing select: " . $conn->error);
}
$stmt->bind_param("i", $tourId);
$stmt->execute();
$stmt->bind_result(
    $tourName,
    $tourLength,
    $tourCost,
    $tourDesc,
    $tourDate,
    $groupSize,
    $transport,
    $imageId,
    $imageURL,
    $imageAlt
);
if (!$stmt->fetch()) {
    die("Tour not found.");
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Tour</title>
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

        <a href="index.php"><button type="button">Home</button></a>
        <a href="tours.php"><button type="button">Tours</button></a>
        <a href="basket.php"><button type="button">Basket</button></a>

        <a href="account.php">
            <button class="profileButton">
                <img class="profileImage"
                     src="https://cdn-icons-png.flaticon.com/512/6522/6522516.png"
                     alt="profileImage.png0">
            </button>
        </a>
    </header>

    <div class="mainBox">
        <div class="mainContentBox">
            <div class="editTourSecond">
                <h2>Edit Tour</h2>

                <form action="editTour.php" method="post">
                    <input type="hidden" name="tourId"  value="<?php echo (int)$tourId; ?>">
                    <input type="hidden" name="imageId" value="<?php echo (int)$imageId; ?>">

                    <label for="tourname">New Tour Location</label><br>
                    <input type="text" id="tourname" name="tourname"
                           value="<?php echo htmlspecialchars($tourName); ?>"><br><br>

                    <label for="tourlength">New Tour Length (Days)</label><br>
                    <input type="number" id="tourlength" name="tourlength"
                           value="<?php echo htmlspecialchars($tourLength); ?>"><br><br>

                    <label for="tourcost">New Tour Cost</label><br>
                    <input type="number" step="0.01" id="tourcost" name="tourcost"
                           value="<?php echo htmlspecialchars($tourCost); ?>"><br><br>

                    <label for="tourdate">New Tour Date</label><br>
                    <input type="date" id="tourdate" name="tourdate"
                           value="<?php echo htmlspecialchars($tourDate); ?>"><br><br>

                    <label for="tourdesc">New Tour Description</label><br>
                    <textarea name="tourdesc" id="tourdesc" rows="10" cols="30">
                        <?php
                        echo htmlspecialchars($tourDesc);
                        ?></textarea><br><br>

                    <label for="groupsize">New Group Size</label><br>
                    <input type="number" id="groupsize" name="groupsize"
                           value="<?php echo htmlspecialchars($groupSize); ?>"><br><br>

                    <label for="transport">Transport</label><br>
                    <select id="transport" name="transport">
                        <option value="Coach" <?php if ($transport === 'Coach') echo 'selected'; ?>>Coach</option>
                        <option value="Premium" <?php if ($transport === 'Premium') echo 'selected'; ?>>Premium</option>
                        <option value="FirstClass" <?php if ($transport === 'FirstClass') echo 'selected'; ?>>First Class</option>
                    </select>

                    <h2>Images</h2>

                    <label for="imageURL">Image URL</label><br>
                    <input type="text" id="imageURL" name="imageURL"
                           value="<?php echo htmlspecialchars($imageURL); ?>"><br><br>

                    <label for="imageAlt">Alt name</label><br>
                    <input type="text" id="imageAlt" name="imageAlt"
                           value="<?php echo htmlspecialchars($imageAlt); ?>"><br><br>

                    <input class="saveChanges" type="submit" value="Save">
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

    <div class="rightSection">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="tours.php">Tours</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="sustainability.php">Sustainability</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>
</footer>
</html>
