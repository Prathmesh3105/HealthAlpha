
<?php
// FULL CONNECTION
$conn = mysqli_connect("localhost", "root", "", "healthalpha");
if (!$conn) {
    die("ERROR: " . mysqli_connect_error() . "<br>1. Start MySQL in XAMPP<br>2. Check phpMyAdmin works");
}

$category = "Focus"; // Change this to the desired category
$sql = "SELECT `Song Name` AS song_name, `Duration` AS duration, `File_path` AS file_path FROM song WHERE `Category` = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<!-- Your HTML stays EXACTLY SAME -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music - HealthAlpha</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header (unchanged) -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <button class="back-btn" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <h1 class="header-title">Music</h1>
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Category Header -->
    <div class="songs-header">
        <div class="container">
            <div class="category-badge">
                <i class="fas fa-spa"></i>
                <span>Focus</span>
            </div>
            <h1>Focus Music</h1>
            <p>Peaceful tracks for deep meditation and relaxation</p>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="songs-list">
                <?php
                $count = 1;
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <a href="player.php?song=<?php echo urlencode($row['song_name']); ?>&file=<?php echo urlencode($row['file_path']); ?>" class="song-item">
                            <div class="song-number"><?php echo $count++; ?></div>
                            <div class="song-cover">
                                <i class="fas fa-spa"></i>
                            </div>
                            <div class="song-info">
                                <h4 class="song-title"><?php echo htmlspecialchars($row['song_name']); ?></h4>
                                <p class="song-duration"><?php echo $row['duration']; ?></p>
                            </div>
                            <button class="song-menu" onclick="event.preventDefault(); alert('Play <?php echo $row['song_name']; ?>');">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </a>
                        <?php
                    }
                } else {
                    echo "<p>No meditation songs found.</p>";
                }
                ?>
            </div>
        </div>
    </main>
</body>
</html>
<?php $stmt->close(); $conn->close(); ?>                            