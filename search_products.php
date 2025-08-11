<?php
require_once 'admin/db_connect.php';

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    // Query for products matching the search term
    $stmt = $conn->prepare("SELECT p.item_code, p.name, c.name AS category 
                            FROM products p 
                            JOIN categories c ON p.category_id = c.id 
                            WHERE p.name LIKE ? OR c.name LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        // Now use item_code to create link
        $row['link'] = 'index.php?page=view_product&c=' . urlencode($row['item_code']);
        $products[] = $row;
    }

    echo json_encode(['products' => $products]);
}
?>
