<?php
require_once '../classloader.php';

if (isset($_GET['category_id'])) {
    $subcategories = $categoryObj->getSubcategories($_GET['category_id']);
    echo json_encode($subcategories);
}
