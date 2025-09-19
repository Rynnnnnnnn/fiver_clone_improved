<?php
require_once '../classloader.php';

if (isset($_POST['addCategoryBtn'])) {
    $category_name = htmlspecialchars(trim($_POST['category_name']));
    if ($categoryObj->createCategory($category_name)) {
        header("Location: ../manage_categories.php");
    }
}

if (isset($_POST['addSubcategoryBtn'])) {
    $category_id = $_POST['category_id'];
    $subcategory_name = htmlspecialchars(trim($_POST['subcategory_name']));
    if ($categoryObj->createSubcategory($subcategory_name, $category_id)) {
        header("Location: ../manage_categories.php");
    }
}
