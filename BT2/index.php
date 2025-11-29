<?php
require_once 'quiz_functions.php';

// Đọc câu hỏi từ file
$questions = readQuestions('questions.txt');

// Xử lý nộp bài
$submitted = false;
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $submitted = true;
    $userAnswers = [];
    
    foreach ($questions as $index => $question) {
        if (isset($_POST['question_' . $index])) {
            $answer = $_POST['question_' . $index];
            $userAnswers[$index] = is_array($answer) ? $answer : [$answer];
        } else {
            $userAnswers[$index] = [];
        }
    }
    
    $result = calculateScore($userAnswers, $questions);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài Thi Trắc Nghiệm - Android Development</title>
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
            max-width: 900px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 15px 15px 0 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #667eea;
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .quiz-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            display: flex;
            justify-content: space-around;
        }
        
        .quiz-info-item {
            text-align: center;
        }
        
        .quiz-info-item strong {
            display: block;
            color: #667eea;
            font-size: 1.5em;
        }
        
        .quiz-content {
            background: white;
            padding: 30px;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .question-block {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        
        .question-text {
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .options {
            margin-left: 10px;
        }
        
        .option {
            margin-bottom: 12px;
            padding: 12px;
            background: white;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .option:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .option label {
            cursor: pointer;
            display: flex;
            align-items: center;
            width: 100%;
        }
        
        .option input[type="radio"],
        .option input[type="checkbox"] {
            margin-right: 10px;
            cursor: pointer;
            width: 18px;
            height: 18px;
        }
        
        .submit-section {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 50px;
            border: none;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .btn-reset {
            background: #6c757d;
            color: white;
            padding: 15px 50px;
            border: none;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            margin-left: 15px;
            transition: all 0.3s ease;
        }
        
        .btn-reset:hover {
            background: #5a6268;
        }
        
        .result-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .result-box h2 {
            color: #667eea;
            font-size: 2em;
            margin-bottom: 20px;
        }
        
        .score {
            font-size: 4em;
            font-weight: bold;
            color: #28a745;
            margin: 20px 0;
        }
        
        .score.low {
            color: #dc3545;
        }
        
        .score.medium {
            color: #ffc107;
        }
        
        .percentage {
            font-size: 1.5em;
            color: #666;
            margin-bottom: 20px;
        }
        
        .btn-retry {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .correct-answer {
            color: #28a745;
            font-weight: bold;
        }
        
        .wrong-answer {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($submitted && $result): ?>
            <!-- Hiển thị kết quả -->
            <div class="result-box">
                <h2>🎉 Kết Quả Bài Thi</h2>
                <div class="score <?php 
                    if ($result['percentage'] >= 80) echo '';
                    elseif ($result['percentage'] >= 50) echo 'medium';
                    else echo 'low';
                ?>">
                    <?php echo $result['score']; ?>/<?php echo $result['total']; ?>
                </div>
                <div class="percentage">
                    Điểm số: <?php echo $result['percentage']; ?>%
                </div>
                <p style="font-size: 1.2em; color: #666;">
                    <?php 
                    if ($result['percentage'] >= 80) {
                        echo "🌟 Xuất sắc! Bạn đã nắm vững kiến thức!";
                    } elseif ($result['percentage'] >= 50) {
                        echo "👍 Khá tốt! Hãy cố gắng thêm nhé!";
                    } else {
                        echo "📚 Cần ôn tập thêm! Đừng nản chí!";
                    }
                    ?>
                </p>
                <a href="index.php" class="btn-retry">🔄 Làm lại</a>
            </div>
        <?php endif; ?>
        
        <div class="header">
            <h1>📱 Bài Thi Trắc Nghiệm</h1>
            <p>Lập Trình Android Development</p>
            <div class="quiz-info">
                <div class="quiz-info-item">
                    <strong><?php echo count($questions); ?></strong>
                    <span>Câu hỏi</span>
                </div>
                <div class="quiz-info-item">
                    <strong>60</strong>
                    <span>Phút</span>
                </div>
                <div class="quiz-info-item">
                    <strong>10</strong>
                    <span>Điểm/câu</span>
                </div>
            </div>
        </div>
        
        <div class="quiz-content">
            <form method="POST" action="">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="question-block">
                        <div class="question-text">
                            Câu <?php echo ($index + 1); ?>: <?php echo htmlspecialchars($question['question']); ?>
                            <?php if (count($question['answers']) > 1): ?>
                                <span style="color: #dc3545; font-size: 0.9em;">(Chọn nhiều đáp án)</span>
                            <?php endif; ?>
                        </div>
                        <div class="options">
                            <?php 
                            $inputType = count($question['answers']) > 1 ? 'checkbox' : 'radio';
                            $inputName = $inputType === 'checkbox' ? 'question_' . $index . '[]' : 'question_' . $index;
                            ?>
                            <?php foreach ($question['options'] as $key => $option): ?>
                                <div class="option">
                                    <label>
                                        <input type="<?php echo $inputType; ?>" 
                                               name="<?php echo $inputName; ?>" 
                                               value="<?php echo $key; ?>"
                                               <?php echo $submitted ? 'disabled' : ''; ?>>
                                        <span><?php echo $key; ?>. <?php echo htmlspecialchars($option); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if ($submitted): ?>
                            <div style="margin-top: 15px; padding: 10px; background: #e9ecef; border-radius: 5px;">
                                <strong>Đáp án đúng: </strong>
                                <span class="correct-answer">
                                    <?php echo implode(', ', $question['answers']); ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                
                <?php if (!$submitted): ?>
                    <div class="submit-section">
                        <button type="submit" name="submit" class="btn-submit">
                            ✓ Nộp Bài
                        </button>
                        <button type="reset" class="btn-reset">
                            ↺ Làm lại
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>