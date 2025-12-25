<?php
include "config/db.php";

/* AUTH CHECK */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

/* SOFT DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "UPDATE anime SET deleted_at = NOW() WHERE ID = $id");
    header("Location: admin.php");
    exit();
}

/* ADD ANIME */
if (isset($_POST['add'])) {
    $Title = $_POST['Title'];
    $Description = $_POST['Description'];
    $Category = $_POST['Category'];
    $Status = $_POST['Status'];
    $Type = $_POST['Type'];
    $Image = "images/" . $_POST['Image'];

    mysqli_query($conn, "INSERT INTO anime 
        (Title, Description, Category, Status, Type, Image)
        VALUES ('$Title','$Description','$Category','$Status','$Type','$Image')");
}

/* UPDATE ANIME */
if (isset($_POST['update'])) {
    $id = $_POST['ID'];
    $Title = $_POST['Title'];
    $Description = $_POST['Description'];
    $Category = $_POST['Category'];
    $Status = $_POST['Status'];
    $Type = $_POST['Type'];
    $Image = "images/" . $_POST['Image'];

    mysqli_query($conn, "UPDATE anime SET
        Title='$Title',
        Description='$Description',
        Category='$Category',
        Status='$Status',
        Type='$Type',
        Image='$Image'
        WHERE ID=$id");

    header("Location: admin.php");
    exit();
}

/* PAGINATION SETUP */
$limit = 10; // records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$result = mysqli_query($conn, 
    "SELECT * FROM anime 
     WHERE deleted_at IS NULL 
     ORDER BY ID DESC 
     LIMIT $limit OFFSET $offset"
);

/* TOTAL RECORDS */
$totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM anime WHERE deleted_at IS NULL");
$totalRow = mysqli_fetch_assoc($totalResult);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-dark text-white">
<div class="container mt-4">

<div class="position-absolute top-0 end-0 m-3">
    <a href="login.php" class="btn logout-custom btn-lg">Logout</a>
</div>

<h1 class="text-center mb-4">Anime World</h1>

<!-- Add Anime Button -->
<button type="button" class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#animeModal"
        onclick="openModal()">Add Anime</button>

<!-- Anime Modal (Add & Edit) -->
<div class="modal fade" id="animeModal" tabindex="-1" aria-labelledby="animeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content bg-secondary text-white">
      <div class="modal-header">
        <h5 class="modal-title" id="animeModalLabel">Add Anime</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST">
        <input type="hidden" name="ID" id="animeID">
        <div class="modal-body">
          <input name="Title" id="animeTitle" class="form-control mb-2" placeholder="Title" required>
          <textarea name="Description" id="animeDescription" class="form-control mb-2" placeholder="Description" required></textarea>
          <select name="Category" id="animeCategory" class="form-control mb-2" required>
              <option value="trending">Trending</option>
              <option value="popular">Popular</option>
              <option value="upcoming">Upcoming</option>
          </select>
          <select name="Status" id="animeStatus" class="form-control mb-2" required>
              <option value="Ongoing">Ongoing</option>
              <option value="Completed">Completed</option>
          </select>
          <select name="Type" id="animeType" class="form-control mb-2" required>
              <option value="Series">Series</option>
              <option value="Movie">Movie</option>
          </select>
          <input name="Image" id="animeImage" class="form-control mb-2" placeholder="image.jpg">
        </div>
        <div class="modal-footer">
          <button type="submit" name="add" id="modalAddBtn" class="btn btn-danger">Add Anime</button>
          <button type="submit" name="update" id="modalUpdateBtn" class="btn btn-warning d-none">Update Anime</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Anime Table -->
<table class="table table-dark table-striped align-middle">
    <thead>
    <tr>
        <th>Image</th>
        <th>Title</th>
        <th>Category</th>
        <th>Status</th>
        <th>Type</th>
        <th width="180">Action</th>
    </tr>
    </thead>

    <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><img src="<?php echo $row['Image']; ?>" width="70"></td>
            <td><?php echo $row['Title']; ?></td>
            <td><?php echo ucfirst($row['Category']); ?></td>
            <td><?php echo $row['Status']; ?></td>
            <td><?php echo $row['Type']; ?></td>
            <td>
                <button class="btn btn-warning" 
                        onclick='openModal(<?php echo json_encode([
                            'ID' => $row['ID'],
                            'Title' => $row['Title'],
                            'Description' => $row['Description'],
                            'Category' => $row['Category'],
                            'Status' => $row['Status'],
                            'Type' => $row['Type'],
                            'Image' => basename($row['Image'])
                        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'>
                    Edit
                </button>
                <a href="admin.php?delete=<?php echo $row['ID']; ?>"
                   onclick="return confirm('Soft delete this anime?')"
                   class="btn btn-danger">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav>
  <ul class="pagination justify-content-center mt-3">
    <?php for($i=1; $i<=$totalPages; $i++): ?>
        <li class="page-item <?= ($i==$page)?'active':'' ?>">
            <a class="page-link" href="admin.php?page=<?= $i ?>"><?= $i ?></a>
        </li>
    <?php endfor; ?>
  </ul>
</nav>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openModal(anime = null) {
    const modalLabel = document.getElementById('animeModalLabel');
    const addBtn = document.getElementById('modalAddBtn');
    const updateBtn = document.getElementById('modalUpdateBtn');

    if(anime) {
        // Edit mode
        modalLabel.textContent = "Edit Anime";
        document.getElementById('animeID').value = anime.ID;
        document.getElementById('animeTitle').value = anime.Title;
        document.getElementById('animeDescription').value = anime.Description;
        document.getElementById('animeCategory').value = anime.Category;
        document.getElementById('animeStatus').value = anime.Status;
        document.getElementById('animeType').value = anime.Type;
        document.getElementById('animeImage').value = anime.Image;

        addBtn.classList.add('d-none');
        updateBtn.classList.remove('d-none');
    } else {
        // Add mode
        modalLabel.textContent = "Add Anime";
        document.getElementById('animeID').value = '';
        document.getElementById('animeTitle').value = '';
        document.getElementById('animeDescription').value = '';
        document.getElementById('animeCategory').value = 'trending';
        document.getElementById('animeStatus').value = 'Ongoing';
        document.getElementById('animeType').value = 'Series';
        document.getElementById('animeImage').value = '';

        addBtn.classList.remove('d-none');
        updateBtn.classList.add('d-none');
    }

    var myModal = new bootstrap.Modal(document.getElementById('animeModal'));
    myModal.show();
}
</script>
</body>
</html>
