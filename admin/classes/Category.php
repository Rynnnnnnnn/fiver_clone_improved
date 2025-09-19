<?php
class Category extends Database {

    public function createCategory($category_name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$category_name]);
    }

    public function createSubcategory($subcategory_name, $category_id) {
        $sql = "INSERT INTO subcategories (subcategory_name, category_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$subcategory_name, $category_id]);
    }

    public function getCategories() {
        $sql = "SELECT * FROM categories ORDER BY date_added DESC";
        return $this->executeQuery($sql);
    }

    public function getSubcategories($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ? ORDER BY date_added DESC";
        return $this->executeQuery($sql, [$category_id]);
    }

    public function getCategoriesWithSubcategories() {
        $sql = "SELECT c.category_id, c.category_name, s.subcategory_id, s.subcategory_name 
                FROM categories c 
                LEFT JOIN subcategories s ON c.category_id = s.category_id 
                ORDER BY c.category_name, s.subcategory_name";
        $results = $this->executeQuery($sql);
        $categories = [];
        foreach ($results as $row) {
            if (!isset($categories[$row['category_id']])) {
                $categories[$row['category_id']] = [
                    'category_id' => $row['category_id'],
                    'category_name' => $row['category_name'],
                    'subcategories' => []
                ];
            }
            if ($row['subcategory_id']) {
                $categories[$row['category_id']]['subcategories'][] = [
                    'subcategory_id' => $row['subcategory_id'],
                    'subcategory_name' => $row['subcategory_name']
                ];
            }
        }
        return $categories;
    }
}
?>