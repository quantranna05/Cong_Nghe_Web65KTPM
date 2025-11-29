<?php
/**
 * Đọc và phân tích file câu hỏi trắc nghiệm
 */
function readQuestions($filename) {
    if (!file_exists($filename)) {
        return [];
    }
    
    $content = file_get_contents($filename);
    $lines = explode("\n", $content);
    
    $questions = [];
    $currentQuestion = null;
    
    foreach ($lines as $line) {
        $line = trim($line);
        
        // Bỏ qua dòng trống
        if (empty($line)) {
            if ($currentQuestion !== null) {
                $questions[] = $currentQuestion;
                $currentQuestion = null;
            }
            continue;
        }
        
        // Phát hiện câu hỏi (bắt đầu bằng chữ cái A-Z hoặc số)
        if (preg_match('/^(.+)\?$/', $line) || 
            (preg_match('/^[A-Z]\./', $line) === 0 && strpos($line, 'ANSWER:') === false)) {
            if ($currentQuestion !== null) {
                $questions[] = $currentQuestion;
            }
            $currentQuestion = [
                'question' => $line,
                'options' => [],
                'answers' => []
            ];
        }
        // Phát hiện đáp án (A. B. C. D.)
        elseif (preg_match('/^([A-D])\.\s*(.+)$/', $line, $matches)) {
            if ($currentQuestion !== null) {
                $currentQuestion['options'][$matches[1]] = trim($matches[2]);
            }
        }
        // Phát hiện đáp án đúng (ANSWER:)
        elseif (strpos($line, 'ANSWER:') === 0) {
            $answerPart = trim(substr($line, 7)); // Bỏ "ANSWER:"
            $answers = array_map('trim', explode(',', $answerPart));
            if ($currentQuestion !== null) {
                $currentQuestion['answers'] = $answers;
            }
        }
    }
    
    // Thêm câu hỏi cuối cùng
    if ($currentQuestion !== null) {
        $questions[] = $currentQuestion;
    }
    
    return $questions;
}

/**
 * Kiểm tra đáp án
 */
function checkAnswer($userAnswers, $correctAnswers) {
    if (count($userAnswers) !== count($correctAnswers)) {
        return false;
    }
    
    sort($userAnswers);
    sort($correctAnswers);
    
    return $userAnswers === $correctAnswers;
}

/**
 * Tính điểm
 */
function calculateScore($userAnswers, $questions) {
    $score = 0;
    $total = count($questions);
    
    foreach ($questions as $index => $question) {
        $userAnswer = isset($userAnswers[$index]) ? $userAnswers[$index] : [];
        if (!is_array($userAnswer)) {
            $userAnswer = [$userAnswer];
        }
        
        if (checkAnswer($userAnswer, $question['answers'])) {
            $score++;
        }
    }
    
    return [
        'score' => $score,
        'total' => $total,
        'percentage' => ($total > 0) ? round(($score / $total) * 100, 2) : 0
    ];
}
?>