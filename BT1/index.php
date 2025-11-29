
<?php
require_once 'flowers.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4 loại hoa tuyệt đẹp</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        
        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .subtitle {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .flower-item {
            background: white;
            margin-bottom: 30px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .flower-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 12px rgba(0,0,0,0.15);
        }
        
        .flower-item img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        
        .flower-content {
            padding: 20px;
        }
        
        .flower-content h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.8em;
        }
        
        .flower-content p {
            color: #666;
            font-size: 1.1em;
            line-height: 1.8;
        }
        
        .admin-link {
            text-align: center;
            margin-top: 30px;
        }
        
        .admin-link a {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        
        .admin-link a:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🌸 4 Loại Hoa Tuyệt Đẹp 🌸</h1>
            <p class="subtitle">Thích hợp trồng để khoe hương sắc dịp xuân hè</p>
        </header>
        
        <?php foreach ($flowers as $index => $flower): ?>
        <div class="flower-item">
            <img src="<?php echo htmlspecialchars($flower['image']); ?>" 
                 alt="<?php echo htmlspecialchars($flower['name']); ?>">
            <div class="flower-content">
                <h2><?php echo ($index + 1) . '. ' . htmlspecialchars($flower['name']); ?></h2>
                <p><?php echo htmlspecialchars($flower['description']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="admin-link">
            <a href="admin.php">🔐 Trang Quản Trị</a>
        </div>
    </div>
</body>
</html>