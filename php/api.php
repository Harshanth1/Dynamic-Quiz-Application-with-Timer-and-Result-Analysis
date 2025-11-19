<?php
// api.php - Main API endpoint handler for the Quiz Application

require_once 'config.php';
require_once 'quiz_data.php';

// Get the request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Route the request based on action
switch ($action) {
    case 'start_quiz':
        handleStartQuiz();
        break;
    case 'get_question':
        handleGetQuestion();
        break;
    case 'save_answer':
        handleSaveAnswer();
        break;
    case 'submit_quiz':
        handleSubmitQuiz();
        break;
    case 'get_results':
        handleGetResults();
        break;
    case 'reset_quiz':
        handleResetQuiz();
        break;
    case 'get_quiz_status':
        handleGetQuizStatus();
        break;
    case 'set_question_index':
        handleSetQuestionIndex();
        break;
    default:
        sendResponse(['error' => 'Invalid action'], 400);
        break;
}

// Start a new quiz session
function handleStartQuiz() {
    global $quizData;
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(['error' => 'Method not allowed'], 405);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $category = $input['category'] ?? 'general';
    $difficulty = $input['difficulty'] ?? 'easy';
    
    // Validate category and difficulty
    if (!isset($quizData[$category][$difficulty])) {
        sendResponse(['error' => 'Invalid category or difficulty'], 400);
        return;
    }
    
    // Initialize quiz state
    $_SESSION['quiz_state'] = [
        'current_category' => $category,
        'current_difficulty' => $difficulty,
        'current_question_index' => 0,
        'questions' => $quizData[$category][$difficulty],
        'user_answers' => array_fill(0, count($quizData[$category][$difficulty]), null),
        'time_spent_per_question' => array_fill(0, count($quizData[$category][$difficulty]), 0),
        'quiz_started' => true,
        'quiz_completed' => false,
        'start_time' => time()
    ];
    
    sendResponse([
        'success' => true,
        'total_questions' => count($quizData[$category][$difficulty]),
        'timer_duration' => getTimerDuration($difficulty)
    ]);
}

// Get current question
function handleGetQuestion() {
    if (!isQuizStarted()) {
        sendResponse(['error' => 'Quiz not started'], 400);
        return;
    }
    
    $quizState = $_SESSION['quiz_state'];
    
    // Allow override of question index via GET parameter
    $questionIndex = isset($_GET['index']) ? (int)$_GET['index'] : $quizState['current_question_index'];
    
    if ($questionIndex < 0 || $questionIndex >= count($quizState['questions'])) {
        sendResponse(['error' => 'Invalid question index'], 400);
        return;
    }
    
    // Update current question index in session
    $_SESSION['quiz_state']['current_question_index'] = $questionIndex;
    
    $question = $quizState['questions'][$questionIndex];
    
    // Don't send the correct answer to the client
    $response = [
        'question' => $question['question'],
        'options' => $question['options'],
        'question_index' => $questionIndex,
        'total_questions' => count($quizState['questions']),
        'timer_duration' => getTimerDuration($quizState['current_difficulty']),
        'user_answer' => $quizState['user_answers'][$questionIndex]
    ];
    
    sendResponse($response);
}

// Save user's answer
function handleSaveAnswer() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(['error' => 'Method not allowed'], 405);
        return;
    }
    
    if (!isQuizStarted()) {
        sendResponse(['error' => 'Quiz not started'], 400);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $questionIndex = $input['question_index'] ?? -1;
    $answer = $input['answer'] ?? null;
    $timeSpent = $input['time_spent'] ?? 0;
    
    if ($questionIndex < 0 || $questionIndex >= count($_SESSION['quiz_state']['questions'])) {
        sendResponse(['error' => 'Invalid question index'], 400);
        return;
    }
    
    // Save answer and time
    $_SESSION['quiz_state']['user_answers'][$questionIndex] = $answer;
    $_SESSION['quiz_state']['time_spent_per_question'][$questionIndex] = $timeSpent;
    $_SESSION['quiz_state']['current_question_index'] = $questionIndex;
    
    sendResponse(['success' => true]);
}

// Submit the complete quiz
function handleSubmitQuiz() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(['error' => 'Method not allowed'], 405);
        return;
    }
    
    if (!isQuizStarted()) {
        sendResponse(['error' => 'Quiz not started'], 400);
        return;
    }
    
    // Mark quiz as completed
    $_SESSION['quiz_state']['quiz_completed'] = true;
    $_SESSION['quiz_state']['end_time'] = time();
    
    // Calculate results
    $results = calculateResults();
    
    sendResponse([
        'success' => true,
        'results' => $results
    ]);
}

// Get quiz results
function handleGetResults() {
    if (!isQuizStarted() || !$_SESSION['quiz_state']['quiz_completed']) {
        sendResponse(['error' => 'Quiz not completed'], 400);
        return;
    }
    
    $results = calculateResults();
    sendResponse($results);
}

// Reset quiz session
function handleResetQuiz() {
    $_SESSION['quiz_state'] = [
        'current_category' => null,
        'current_difficulty' => null,
        'current_question_index' => 0,
        'user_answers' => [],
        'time_spent_per_question' => [],
        'quiz_started' => false,
        'quiz_completed' => false
    ];
    
    sendResponse(['success' => true]);
}

// Get quiz status (for indicators)
function handleGetQuizStatus() {
    if (!isQuizStarted()) {
        sendResponse(['error' => 'Quiz not started'], 400);
        return;
    }
    
    $quizState = $_SESSION['quiz_state'];
    $answeredQuestions = [];
    
    // Find which questions have been answered
    for ($i = 0; $i < count($quizState['user_answers']); $i++) {
        if ($quizState['user_answers'][$i] !== null) {
            $answeredQuestions[] = $i;
        }
    }
    
    sendResponse([
        'current_question_index' => $quizState['current_question_index'],
        'answered_questions' => $answeredQuestions,
        'total_questions' => count($quizState['questions'])
    ]);
}

// Set current question index
function handleSetQuestionIndex() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(['error' => 'Method not allowed'], 405);
        return;
    }
    
    if (!isQuizStarted()) {
        sendResponse(['error' => 'Quiz not started'], 400);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $questionIndex = $input['question_index'] ?? -1;
    
    if ($questionIndex < 0 || $questionIndex >= count($_SESSION['quiz_state']['questions'])) {
        sendResponse(['error' => 'Invalid question index'], 400);
        return;
    }
    
    $_SESSION['quiz_state']['current_question_index'] = $questionIndex;
    sendResponse(['success' => true]);
}

// Helper function to check if quiz is started
function isQuizStarted() {
    return isset($_SESSION['quiz_state']) && $_SESSION['quiz_state']['quiz_started'];
}

// Helper function to get timer duration based on difficulty
function getTimerDuration($difficulty) {
    switch ($difficulty) {
        case 'easy':
            return QUIZ_TIMER_EASY;
        case 'medium':
            return QUIZ_TIMER_MEDIUM;
        case 'hard':
            return QUIZ_TIMER_HARD;
        default:
            return QUIZ_TIMER_EASY;
    }
}

// Calculate quiz results
function calculateResults() {
    $quizState = $_SESSION['quiz_state'];
    $questions = $quizState['questions'];
    $userAnswers = $quizState['user_answers'];
    $timeSpent = $quizState['time_spent_per_question'];
    
    $correctCount = 0;
    $incorrectCount = 0;
    $detailedResults = [];
    
    for ($i = 0; $i < count($questions); $i++) {
        $isCorrect = $userAnswers[$i] === $questions[$i]['correct'];
        if ($isCorrect) {
            $correctCount++;
        } else {
            $incorrectCount++;
        }
        
        $detailedResults[] = [
            'question' => $questions[$i]['question'],
            'options' => $questions[$i]['options'],
            'user_answer' => $userAnswers[$i],
            'correct_answer' => $questions[$i]['correct'],
            'is_correct' => $isCorrect,
            'time_spent' => $timeSpent[$i]
        ];
    }
    
    $totalQuestions = count($questions);
    $percentage = round(($correctCount / $totalQuestions) * 100);
    $totalTime = array_sum($timeSpent);
    
    return [
        'total_questions' => $totalQuestions,
        'correct_count' => $correctCount,
        'incorrect_count' => $incorrectCount,
        'percentage' => $percentage,
        'total_time' => $totalTime,
        'time_spent_per_question' => $timeSpent,
        'detailed_results' => $detailedResults,
        'category' => $quizState['current_category'],
        'difficulty' => $quizState['current_difficulty']
    ];
}

// Send JSON response
function sendResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}
?>