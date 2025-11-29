<?php
require_once 'csv_functions.php';

// Đọc file CSV
$csvData = readCSV('accounts.csv');
$headers = $csvData['headers'];
$allData = $csvData['data'];
$error = $csvData['error'];

// Xử lý tìm kiếm
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchField = isset($_GET['field']) ? $_GET['field'] : null;

// Xử lý sắp xếp
$sortField = isset($_GET['sort']) ? $_GET['sort'] : 'username';
$sortOrder = isset($_GET['order']) ? $_GET['order'] : 'asc';

// Áp dụng tìm kiếm
$data = searchCSV($allData, $searchTerm, $searchField);

// Áp dụng sắp xếp
$data = sortCSV($data, $sortField, $sortOrder);

// Lấy thống kê
$stats = getStatistics($allData);

// Phân trang
$perPage = 20;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$totalRecords = count($data);
$totalPages = ceil($totalRecords / $perPage);
$offset = ($page - 1) * $perPage;
$paginatedData = array_slice($data, $offset, $perPage);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Tài khoản Sinh viên</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #667eea;
            font-size: 2.2em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 0.9em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 2.5em;
            font-weight: bold;
            color: #667eea;
        }
        
        .controls {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .search-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: end;
        }
        
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }
        
        thead {
            background: #667eea;
            color: white;
        }
        
        th {
            padding: 15px 10px;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
            position: relative;
        }
        
        th a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        th a:hover {
            text-decoration: underline;
        }
        
        .sort-icon {
            font-size: 0.8em;
        }
        
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e9ecef;
        }
        
        tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.2em;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .pagination a,
        .pagination span {
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .pagination a {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        
        .pagination .active {
            background: #667eea;
            color: white;
            border: 2px solid #667eea;
        }
        
        .pagination .disabled {
            background: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
            border: 2px solid #e9ecef;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }
        
        .badge-primary {
            background: #e7f0ff;
            color: #667eea;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }
            
            .form-group {
                width: 100%;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <span>👥</span>
                Quản lý Tài khoản Sinh viên
            </h1>
            <p>Hiển thị danh sách tài khoản từ file CSV - Tiền đề cho việc lưu vào CSDL</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php else: ?>
            <!-- Thống kê -->
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Tổng số tài khoản</h3>
                    <div class="number"><?php echo $stats['total']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Số lớp</h3>
                    <div class="number"><?php echo count($stats['classes']); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Số khóa học</h3>
                    <div class="number"><?php echo count($stats['courses']); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Kết quả tìm kiếm</h3>
                    <div class="number"><?php echo $totalRecords; ?></div>
                </div>
            </div>
            
            <!-- Tìm kiếm và lọc -->
            <div class="controls">
                <form method="GET" action="" class="search-form">
                    <div class="form-group">
                        <label for="search">🔍 Tìm kiếm</label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               placeholder="Nhập từ khóa..."
                               value="<?php echo htmlspecialchars($searchTerm); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="field">Tìm theo trường</label>
                        <select id="field" name="field">
                            <option value="">Tất cả</option>
                            <?php foreach ($headers as $header): ?>
                                <option value="<?php echo htmlspecialchars($header); ?>"
                                        <?php echo $searchField === $header ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($header); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                        <a href="index.php" class="btn btn-secondary">Làm mới</a>
                    </div>
                </form>
            </div>
            
            <!-- Bảng dữ liệu -->
            <div class="table-container">
                <?php if (empty($paginatedData)): ?>
                    <div class="no-data">
                        😔 Không tìm thấy dữ liệu phù hợp
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">STT</th>
                                <?php foreach ($headers as $header): ?>
                                    <th>
                                        <a href="?sort=<?php echo urlencode($header); ?>&order=<?php echo $sortField === $header && $sortOrder === 'asc' ? 'desc' : 'asc'; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?><?php echo $searchField ? '&field=' . urlencode($searchField) : ''; ?>">
                                            <?php echo htmlspecialchars($header); ?>
                                            <?php if ($sortField === $header): ?>
                                                <span class="sort-icon">
                                                    <?php echo $sortOrder === 'asc' ? '▲' : '▼'; ?>
                                                </span>
                                            <?php endif; ?>
                                        </a>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paginatedData as $index => $row): ?>
                                <tr>
                                    <td><?php echo $offset + $index + 1; ?></td>
                                    <?php foreach ($headers as $header): ?>
                                        <td>
                                            <?php if ($header === 'city'): ?>
                                                <span class="badge badge-primary">
                                                    <?php echo htmlspecialchars($row[$header]); ?>
                                                </span>
                                            <?php elseif ($header === 'course1'): ?>
                                                <span class="badge badge-success">
                                                    <?php echo htmlspecialchars($row[$header]); ?>
                                                </span>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars($row[$header]); ?>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <!-- Phân trang -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?><?php echo $searchField ? '&field=' . urlencode($searchField) : ''; ?>&sort=<?php echo urlencode($sortField); ?>&order=<?php echo $sortOrder; ?>">
                                    ← Trước
                                </a>
                            <?php else: ?>
                                <span class="disabled">← Trước</span>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="active"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="?page=<?php echo $i; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?><?php echo $searchField ? '&field=' . urlencode($searchField) : ''; ?>&sort=<?php echo urlencode($sortField); ?>&order=<?php echo $sortOrder; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?php echo $page + 1; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?><?php echo $searchField ? '&field=' . urlencode($searchField) : ''; ?>&sort=<?php echo urlencode($sortField); ?>&order=<?php echo $sortOrder; ?>">
                                    Sau →
                                </a>
                            <?php else: ?>
                                <span class="disabled">Sau →</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>