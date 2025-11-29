<?php
/**
 * Đọc file CSV và trả về mảng dữ liệu
 */
function readCSV($filename) {
    if (!file_exists($filename)) {
        return [
            'headers' => [],
            'data' => [],
            'error' => 'File không tồn tại!'
        ];
    }
    
    $file = fopen($filename, 'r');
    if (!$file) {
        return [
            'headers' => [],
            'data' => [],
            'error' => 'Không thể mở file!'
        ];
    }
    
    // Đọc dòng đầu tiên (headers)
    $headers = fgetcsv($file);
    
    // Đọc các dòng dữ liệu
    $data = [];
    while (($row = fgetcsv($file)) !== false) {
        if (count($row) === count($headers)) {
            $rowData = [];
            foreach ($headers as $index => $header) {
                $rowData[$header] = $row[$index];
            }
            $data[] = $rowData;
        }
    }
    
    fclose($file);
    
    return [
        'headers' => $headers,
        'data' => $data,
        'error' => null
    ];
}

/**
 * Tìm kiếm trong dữ liệu CSV
 */
function searchCSV($data, $searchTerm, $searchField = null) {
    if (empty($searchTerm)) {
        return $data;
    }
    
    $result = [];
    $searchTerm = mb_strtolower($searchTerm, 'UTF-8');
    
    foreach ($data as $row) {
        $found = false;
        
        if ($searchField && isset($row[$searchField])) {
            // Tìm kiếm theo trường cụ thể
            if (mb_strpos(mb_strtolower($row[$searchField], 'UTF-8'), $searchTerm) !== false) {
                $found = true;
            }
        } else {
            // Tìm kiếm trong tất cả các trường
            foreach ($row as $value) {
                if (mb_strpos(mb_strtolower($value, 'UTF-8'), $searchTerm) !== false) {
                    $found = true;
                    break;
                }
            }
        }
        
        if ($found) {
            $result[] = $row;
        }
    }
    
    return $result;
}

/**
 * Sắp xếp dữ liệu CSV
 */
function sortCSV($data, $sortField, $sortOrder = 'asc') {
    if (empty($data) || !$sortField) {
        return $data;
    }
    
    usort($data, function($a, $b) use ($sortField, $sortOrder) {
        $valueA = isset($a[$sortField]) ? $a[$sortField] : '';
        $valueB = isset($b[$sortField]) ? $b[$sortField] : '';
        
        $comparison = strcasecmp($valueA, $valueB);
        
        return $sortOrder === 'desc' ? -$comparison : $comparison;
    });
    
    return $data;
}

/**
 * Lấy thống kê từ dữ liệu
 */
function getStatistics($data) {
    if (empty($data)) {
        return [
            'total' => 0,
            'classes' => [],
            'courses' => []
        ];
    }
    
    $classes = [];
    $courses = [];
    
    foreach ($data as $row) {
        // Đếm số lượng theo lớp
        if (isset($row['city'])) {
            $class = $row['city'];
            $classes[$class] = isset($classes[$class]) ? $classes[$class] + 1 : 1;
        }
        
        // Đếm số lượng theo khóa học
        if (isset($row['course1'])) {
            $course = $row['course1'];
            $courses[$course] = isset($courses[$course]) ? $courses[$course] + 1 : 1;
        }
    }
    
    return [
        'total' => count($data),
        'classes' => $classes,
        'courses' => $courses
    ];
}
?>