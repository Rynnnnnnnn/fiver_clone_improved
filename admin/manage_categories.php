<?php
require_once 'classloader.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: ../login.php");
}

$categories = $categoryObj->getCategories();

?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
    <title>Manage Categories</title>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
        <h1 class="text-center mt-4">Manage Categories</h1>
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h2>Add Category</h2></div>
                    <div class="card-body">
                        <form action="core/handleForms.php" method="POST">
                            <div class="form-group">
                                <input type="text" name="category_name" class="form-control" placeholder="Category Name" required>
                            </div>
                            <button type="submit" name="addCategoryBtn" class="btn btn-primary">Add Category</button>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header"><h2>Add Subcategory</h2></div>
                    <div class="card-body">
                        <form action="core/handleForms.php" method="POST">
                            <div class="form-group">
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['category_id'] ?>"><?= $category['category_name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" name="subcategory_name" class="form-control" placeholder="Subcategory Name" required>
                            </div>
                            <button type="submit" name="addSubcategoryBtn" class="btn btn-primary">Add Subcategory</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h2>Existing Categories</h2></div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($categories as $category): ?>
                                <li class="list-group-item"><?= $category['category_name'] ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>