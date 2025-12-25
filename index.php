<?php
include "config/db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] === 'admin') {
    header("Location: admin.php");
    exit();
}

$StatusFilter = isset($_GET['status']) ? $_GET['status'] : "all";
$SearchQuery = isset($_GET['search']) ? $_GET['search'] : "";

function GetAnimeQuery($Category, $StatusFilter, $conn, $SearchQuery = "") {
    $query = "SELECT * FROM anime WHERE Category='$Category'";

    if ($StatusFilter == "ongoing" || $StatusFilter == "completed") {
        $query .= " AND Status='" . ucfirst($StatusFilter) . "'";
    }

    if (!empty($SearchQuery)) {
        $SearchQuery = mysqli_real_escape_string($conn, $SearchQuery);
        $query .= " AND Title LIKE '%$SearchQuery%'";
    }

    $result = mysqli_query($conn, $query);
    if (!$result) die("Query failed: " . mysqli_error($conn));
    return $result;
}

$TrendingAnime = GetAnimeQuery("trending", $StatusFilter, $conn, $SearchQuery);
$PopularAnime  = GetAnimeQuery("popular", $StatusFilter, $conn, $SearchQuery);
$UpcomingAnime = GetAnimeQuery("upcoming", $StatusFilter, $conn, $SearchQuery);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Anime World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-dark text-white">

<div class="position-absolute top-0 end-0 m-3">
    <a href="login.php" class="btn logout-custom btn-lg">Logout</a>
</div>

<div class="container mt-4">
    <h1 class="text-center mb-4">Anime World</h1>

<div class="text-center mb-3">
    <form method="GET" action="index.php" class="d-inline-block">
        <input type="text" 
               name="search" 
               class="form-control d-inline-block me-2"
               style="width:300px;" 
               placeholder="Search"
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

       <button type="submit" class="btn" style="background-color:red; color:white;">
    Search
</button>

    </form>
</div>

    <div class="status-filter text-center mb-4">
        <?php
        $statuses = ['all' => 'All', 'ongoing' => 'Ongoing', 'completed' => 'Completed'];
        foreach ($statuses as $key => $label) {
            $active = ($StatusFilter == $key) ? 'active' : '';
            echo "<a href='index.php?status=$key' class='btn btn-status $active mx-2'>$label</a>";
        }
        ?>
    </div>

    <?php
    function RenderCategory($AnimeList) {
        while ($Row = mysqli_fetch_assoc($AnimeList)):

            $Title       = $Row['Title'] ?? "No Title";
            $Description = $Row['Description'] ?? "No Description";
            $Status      = $Row['Status'] ?? "N/A";
            $Type        = $Row['Type'] ?? "N/A";
            $Image       = $Row['Image'] ?? "images/placeholder.jpg";
    ?>
        <div class="anime-card">
            <img src="<?php echo htmlspecialchars($Image); ?>" alt="<?php echo htmlspecialchars($Title); ?>">

            <div class="anime-info text-center">
                <h6 class="anime-title"><?php echo htmlspecialchars($Title); ?></h6>

                <p class="anime-desc">
                    <?php echo htmlspecialchars($Description); ?>
                </p>

                <div class="anime-badges">
    <span class="badge badge-status"><?php echo htmlspecialchars($Status); ?></span>
    <span class="badge badge-type"><?php echo htmlspecialchars($Type); ?></span>
</div>

            </div>
        </div>
    <?php
        endwhile;
    }
    ?>
    <div class="category-section">
        <h2 class="category-title text-center">Upcoming Anime</h2>
        <div class="anime-row">
            <?php RenderCategory($UpcomingAnime); ?>
        </div>

    <div class="category-section">
        <h2 class="category-title text-center">Trending Anime</h2>
        <div class="anime-row">
            <?php RenderCategory($TrendingAnime); ?>
        </div>
    </div>

    <div class="category-section">
        <h2 class="category-title text-center">Popular Anime</h2>
        <div class="anime-row">
            <?php RenderCategory($PopularAnime); ?>
        </div>
    </div>
    </div>

</div>

</body>
</html>
