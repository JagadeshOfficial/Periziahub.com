<?php
include("../../config/db.php");

$keyword = mysqli_real_escape_string($conn, $_GET['key'] ?? '');
$category = mysqli_real_escape_string($conn, $_GET['category'] ?? '');
$page = (int) ($_GET['page'] ?? 1);
$per_page = 10;
$offset = ($page - 1) * $per_page;

$where = "WHERE 1=1";
if ($keyword)
    $where .= " AND (all_jobs.job_title LIKE '%$keyword%' OR all_jobs.Keyword LIKE '%$keyword%')";
if ($category)
    $where .= " AND all_jobs.category = '$category'";

$sql = "SELECT all_jobs.*, company.company as company_name 
        FROM all_jobs 
        LEFT JOIN company ON all_jobs.customer_email = company.admin 
        $where 
        ORDER BY job_id DESC 
        LIMIT $offset, $per_page";

$query = mysqli_query($conn, $sql);
$jobs = mysqli_fetch_all($query, MYSQLI_ASSOC);

$count_sql = "SELECT COUNT(*) as total FROM all_jobs $where";
$count_query = mysqli_query($conn, $count_sql);
$total = mysqli_fetch_assoc($count_query)['total'];

echo json_encode([
    'status' => 'success',
    'data' => $jobs,
    'pagination' => [
        'total' => (int) $total,
        'per_page' => $per_page,
        'current_page' => $page,
        'total_pages' => ceil($total / $per_page)
    ]
]);
?>