<?php 
require_once 'classloader.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'fiverr_administrator') {
    header("Location: ../login.php");
}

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
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
        <div class="display-4 text-center">Welcome, Administrator <span class="text-success"><?php echo $_SESSION['username']; ?></span>!</div>
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h2>Categories</h2></div>
                    <div class="card-body">
                        <ul>
                            <?php 
                            $categories = $categoryObj->getCategories();
                            foreach ($categories as $category) {
                                echo "<li>{$category['category_name']}</li>";
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h2>Subcategories</h2></div>
                    <div class="card-body">
                        <!-- You can add logic here to display subcategories -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>