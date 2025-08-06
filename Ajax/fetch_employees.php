<?php 


require_once("../config/database_connection.php");
$db = new Database();
$conn = $db->connection;


$limit = 6;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = $_GET['search'] ?? '';
$where = "WHERE 1";
$params = [];
$types = '';
if (!empty($search)) {
    $where .= " AND (name LIKE ? OR department LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= 'ss';
}

$totalSql = "SELECT COUNT(*) as total FROM employees $where";
$totalStmt = $conn->prepare($totalSql);
if ($types) $totalStmt->bind_param($types, ...$params);
$totalStmt->execute();
$totalResult = $totalStmt->get_result();
$total = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($total / $limit);

// $sql = "SELECT * FROM employees $where ORDER BY id DESC LIMIT ?, ?";
$sql = "SELECT e.*, d.file_url FROM employees e 
        LEFT JOIN employee_documents d ON e.id = d.employee_id 
        $where 
        ORDER BY e.id DESC 
        LIMIT ?, ?";

$params[] = $offset;
$params[] = $limit;
$types .= 'ii';

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

echo '<table class="table table-bordered bg-white shadow-sm">';
echo '<thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Manager</th><th>Status</th><th>View Details</th><th>Action</th></tr></thead><tbody>';

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['department']}</td>
        <td>{$row['manager']}</td>
        <td>{$row['status']}</td>
        <td>
            <button class='btn btn-info btn-sm viewBtn' data-id='{$row['id']}'>View</button>";
        if (!empty($row['file_url'])) {
            $safeUrl = htmlspecialchars($row['file_url'], ENT_QUOTES);
            echo " <a href='{$safeUrl}' target='_blank' class='btn btn-sm btn-success'>Download Document</a>";
        }

        echo "</td>";
        echo "<td>
           <button class='btn btn-sm btn-warning editBtn' data-id='{$row['id']}'>Edit</button>
           <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['id']}'>Delete</button>
        </td>
    </tr>";
}
echo '</tbody></table>';
echo '<nav><ul class="pagination justify-content-center">';
for ($i = 1; $i <= $totalPages; $i++) {
    echo "<li class='page-item'><a class='page-link' href='#' data-page='{$i}'>{$i}</a></li>";
}
echo '</ul></nav>';
?>