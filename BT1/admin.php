<?php
require_once 'flowers.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị - Danh Sách Hoa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        
        h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .controls {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-add {
            background: #28a745;
            color: white;
        }
        
        .btn-add:hover {
            background: #218838;
        }
        
        .btn-edit {
            background: #ffc107;
            color: #000;
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .btn-edit:hover {
            background: #e0a800;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
        }
        
        .btn-back:hover {
            background: #5a6268;
        }
        
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        thead {
            background: #667eea;
            color: white;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .flower-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .id-col {
            width: 50px;
            text-align: center;
        }
        
        .image-col {
            width: 120px;
        }
        
        .name-col {
            width: 200px;
            font-weight: bold;
            color: #667eea;
        }
        
        .actions-col {
            width: 180px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🔐 Quản Trị Danh Sách Hoa</h1>
            <p>Quản lý CRUD - Create, Read, Update, Delete</p>
        </header>
        
        <div class="controls">
            <button class="btn btn-add">➕ Thêm Hoa Mới</button>
            <a href="index.php" class="btn btn-back">⬅️ Quay lại trang chủ</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th class="id-col">ID</th>
                    <th class="image-col">Hình Ảnh</th>
                    <th class="name-col">Tên Hoa</th>
                    <th>Mô Tả</th>
                    <th class="actions-col">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flowers as $index => $flower): ?>
                <tr>
                    <td class="id-col"><?php echo $index + 1; ?></td>
                    <td class="image-col">
                        <img src="<?php echo htmlspecialchars($flower['image']); ?>" 
                             alt="<?php echo htmlspecialchars($flower['name']); ?>"
                             class="flower-img">
                    </td>
                    <td class="name-col"><?php echo htmlspecialchars($flower['name']); ?></td>
                    <td><?php echo htmlspecialchars($flower['description']); ?></td>
                    <td class="actions-col">
                        <div class="actions">
                            <button class="btn btn-edit">✏️ Sửa</button>
                            <button class="btn btn-delete">🗑️ Xóa</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>