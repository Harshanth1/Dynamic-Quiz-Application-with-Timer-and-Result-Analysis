// PHP API endpoints
const API_BASE_URL = 'php/api.php';

// Quiz API functions
async function apiCall(action, method = 'GET', data = null) {
    const url = `${API_BASE_URL}?action=${action}`;
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        }
    };
    
    if (data && method === 'POST') {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(url, options);
        const result = await response.json();
        
        if (!response.ok) {
            throw new Error(result.error || 'API request failed');
        }
        
        return result;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

// Quiz State Management
let currentCategory = 'general';
let currentDifficulty = 'easy';
let currentQuestionIndex = 0;
let currentQuestion = null;
let totalQuestions = 0;
let questionStartTime = 0;
let timerInterval = null;
let remainingTime = 30;

// DOM Elements
const landingPage = document.getElementById('landingPage');
const quizPage = document.getElementById('quizPage');
const resultPage = document.getElementById('resultPage');
const startQuizBtn = document.getElementById('startQuizBtn');
const categorySelect = document.getElementById('categorySelect');
const difficultySelect = document.getElementById('difficultySelect');
const questionText = document.getElementById('questionText');
const optionsContainer = document.getElementById('optionsContainer');
const currentQuestionEl = document.getElementById('currentQuestion');
const timerEl = document.getElementById('timer');
const progressFill = document.getElementById('progressFill');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const questionIndicators = document.getElementById('questionIndicators');
const retakeQuizBtn = document.getElementById('retakeQuizBtn');
const changeSettingsBtn = document.getElementById('changeSettingsBtn');

// Event Listeners
startQuizBtn.addEventListener('click', startQuiz);
prevBtn.addEventListener('click', previousQuestion);
nextBtn.addEventListener('click', handleNextButton);
retakeQuizBtn.addEventListener('click', retakeQuiz);
changeSettingsBtn.addEventListener('click', changeSettings);

// Initialize Quiz
async function startQuiz() {
    try {
        currentCategory = categorySelect.value;
        currentDifficulty = difficultySelect.value;
        
        // Start quiz via PHP API
        const response = await apiCall('start_quiz', 'POST', {
            category: currentCategory,
            difficulty: currentDifficulty
        });
        
        totalQuestions = response.total_questions;
        remainingTime = response.timer_duration;
        currentQuestionIndex = 0;
        
        // Show quiz page
        showSection('quizPage');
        
        // Create question indicators
        await createQuestionIndicators();
        
        // Load first question
        await loadQuestion();
    } catch (error) {
        alert('Error starting quiz: ' + error.message);
    }
}

function showSection(sectionName) {
    landingPage.classList.remove('active');
    quizPage.classList.remove('active');
    resultPage.classList.remove('active');
    
    if (sectionName === 'landingPage') {
        landingPage.classList.add('active');
    } else if (sectionName === 'quizPage') {
        quizPage.classList.add('active');
    } else if (sectionName === 'resultPage') {
        resultPage.classList.add('active');
    }
}

async function createQuestionIndicators() {
    questionIndicators.innerHTML = '';
    for (let i = 0; i < totalQuestions; i++) {
        const indicator = document.createElement('div');
        indicator.className = 'indicator';
        indicator.textContent = i + 1;
        indicator.addEventListener('click', () => jumpToQuestion(i));
        questionIndicators.appendChild(indicator);
    }
    await updateIndicators();
}

async function updateIndicators() {
    const indicators = questionIndicators.querySelectorAll('.indicator');
    
    // Try to get quiz status for answered questions
    try {
        const response = await apiCall('get_quiz_status', 'GET');
        const answeredQuestions = response.answered_questions || [];
        
        indicators.forEach((indicator, index) => {
            indicator.classList.remove('active', 'answered');
            if (index === currentQuestionIndex) {
                indicator.classList.add('active');
            } else if (answeredQuestions.includes(index)) {
                indicator.classList.add('answered');
            }
        });
    } catch (error) {
        // Fallback: simple indicator update
        indicators.forEach((indicator, index) => {
            indicator.classList.remove('active', 'answered');
            if (index === currentQuestionIndex) {
                indicator.classList.add('active');
            }
        });
    }
}

async function loadQuestion() {
    try {
        if (timerInterval) {
            clearInterval(timerInterval);
        }
        
        // Get question from PHP API with question index parameter
        const url = `${API_BASE_URL}?action=get_question&index=${currentQuestionIndex}`;
        const response = await fetch(url);
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.error || 'API request failed');
        }
        currentQuestion = result;
        
        // Validate the response structure
        if (!currentQuestion || !currentQuestion.question || !Array.isArray(currentQuestion.options)) {
            throw new Error('Invalid question data received from server');
        }
        
        questionText.textContent = currentQuestion.question;
        
        // Update progress
        currentQuestionEl.textContent = `Question ${currentQuestionIndex + 1}`;
        const progress = ((currentQuestionIndex + 1) / totalQuestions) * 100;
        progressFill.style.width = `${progress}%`;
        
        // Load options
        optionsContainer.innerHTML = '';
        currentQuestion.options.forEach((option, index) => {
            const optionDiv = document.createElement('div');
            optionDiv.className = 'option';
            
            // Only mark as selected if this question was actually answered
            const userAnswer = currentQuestion.user_answer;
            if (userAnswer !== null && userAnswer !== undefined && userAnswer === index) {
                optionDiv.classList.add('selected');
            }
            
            optionDiv.innerHTML = `
                <span class="option-number">${index + 1}</span>
                <span>${option}</span>
            `;
            
            optionDiv.addEventListener('click', () => selectAnswer(index));
            optionsContainer.appendChild(optionDiv);
        });
        
        // Update navigation buttons
        prevBtn.disabled = currentQuestionIndex === 0;
        
        if (currentQuestionIndex === totalQuestions - 1) {
            nextBtn.textContent = 'Submit Quiz';
            nextBtn.classList.remove('btn-secondary');
            nextBtn.classList.add('btn-primary');
            nextBtn.setAttribute('data-action', 'submit');
        } else {
            nextBtn.textContent = 'Next';
            nextBtn.classList.remove('btn-primary');
            nextBtn.classList.add('btn-secondary');
            nextBtn.setAttribute('data-action', 'next');
        }
        
        // Start timer
        startTimer();
        questionStartTime = Date.now();
        
        // Update indicators
        await updateIndicators();
    } catch (error) {
        alert('Error loading question: ' + error.message);
    }
}

function startTimer() {
    remainingTime = currentQuestion.timer_duration;
    timerEl.textContent = remainingTime;
    timerEl.classList.remove('warning', 'danger');
    
    timerInterval = setInterval(() => {
        remainingTime--;
        timerEl.textContent = remainingTime;
        
        if (remainingTime <= 10 && remainingTime > 5) {
            timerEl.classList.add('warning');
        } else if (remainingTime <= 5) {
            timerEl.classList.add('danger');
        }
        
        if (remainingTime <= 0) {
            clearInterval(timerInterval);
            autoMoveToNext();
        }
    }, 1000);
}

async function selectAnswer(optionIndex) {
    try {
        // Calculate time spent
        const timeSpent = Math.floor((Date.now() - questionStartTime) / 1000);
        
        // Save answer via PHP API
        await apiCall('save_answer', 'POST', {
            question_index: currentQuestionIndex,
            answer: optionIndex,
            time_spent: timeSpent
        });
        
        // Update UI
        const options = optionsContainer.querySelectorAll('.option');
        options.forEach((opt, index) => {
            opt.classList.remove('selected');
            if (index === optionIndex) {
                opt.classList.add('selected');
            }
        });
        
        // Update current question state
        currentQuestion.user_answer = optionIndex;
        
        await updateIndicators();
    } catch (error) {
        alert('Error saving answer: ' + error.message);
    }
}

function autoMoveToNext() {
    if (currentQuestionIndex < totalQuestions - 1) {
        nextQuestion();
    } else {
        submitQuiz();
    }
}

async function previousQuestion() {
    if (currentQuestionIndex > 0) {
        // Save current time spent if answer was selected
        if (currentQuestion && currentQuestion.user_answer !== null) {
            const timeSpent = Math.floor((Date.now() - questionStartTime) / 1000);
            try {
                await apiCall('save_answer', 'POST', {
                    question_index: currentQuestionIndex,
                    answer: currentQuestion.user_answer,
                    time_spent: timeSpent
                });
            } catch (error) {
                console.error('Error saving answer:', error);
            }
        }
        
        currentQuestionIndex--;
        await loadQuestion();
    }
}

function handleNextButton() {
    const action = nextBtn.getAttribute('data-action');
    if (action === 'submit') {
        submitQuiz();
    } else {
        nextQuestion();
    }
}

async function nextQuestion() {
    if (currentQuestionIndex < totalQuestions - 1) {
        // Save current time spent
        const timeSpent = Math.floor((Date.now() - questionStartTime) / 1000);
        if (currentQuestion && currentQuestion.user_answer !== null) {
            try {
                await apiCall('save_answer', 'POST', {
                    question_index: currentQuestionIndex,
                    answer: currentQuestion.user_answer,
                    time_spent: timeSpent
                });
            } catch (error) {
                console.error('Error saving answer:', error);
            }
        }
        
        currentQuestionIndex++;
        await loadQuestion();
    }
}

async function jumpToQuestion(index) {
    // Save current time spent
    const timeSpent = Math.floor((Date.now() - questionStartTime) / 1000);
    if (currentQuestion && currentQuestion.user_answer !== null) {
        try {
            await apiCall('save_answer', 'POST', {
                question_index: currentQuestionIndex,
                answer: currentQuestion.user_answer,
                time_spent: timeSpent
            });
        } catch (error) {
            console.error('Error saving answer:', error);
        }
    }
    
    currentQuestionIndex = index;
    await loadQuestion();
}

async function submitQuiz() {
    try {
        if (timerInterval) {
            clearInterval(timerInterval);
        }
        
        // Save current answer if any
        if (currentQuestion.user_answer !== null) {
            const timeSpent = Math.floor((Date.now() - questionStartTime) / 1000);
            await apiCall('save_answer', 'POST', {
                question_index: currentQuestionIndex,
                answer: currentQuestion.user_answer,
                time_spent: timeSpent
            });
        }
        
        // Submit quiz via PHP API
        const response = await apiCall('submit_quiz', 'POST');
        
        // Display results
        displayResults(response.results);
        
        // Show results page
        showSection('resultPage');
    } catch (error) {
        alert('Error submitting quiz: ' + error.message);
    }
}

function displayResults(results) {
    // Update score summary
    document.getElementById('finalScore').textContent = results.correct_count;
    document.getElementById('scorePercentage').textContent = `${results.percentage}%`;
    document.getElementById('correctCount').textContent = results.correct_count;
    document.getElementById('incorrectCount').textContent = results.incorrect_count;
    document.getElementById('totalTime').textContent = `${results.total_time}s`;
    
    // Create charts
    createPerformanceChart(results.correct_count, results.incorrect_count);
    createTimeChart(results.time_spent_per_question);
    
    // Create detailed results
    createDetailedResults(results.detailed_results);
}

function createPerformanceChart(correct, incorrect) {
    const ctx = document.getElementById('performanceChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (window.performanceChartInstance) {
        window.performanceChartInstance.destroy();
    }
    
    window.performanceChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Correct', 'Incorrect'],
            datasets: [{
                data: [correct, incorrect],
                backgroundColor: ['#28a745', '#dc3545'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
}

function createTimeChart(timeSpentPerQuestion) {
    const ctx = document.getElementById('timeChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (window.timeChartInstance) {
        window.timeChartInstance.destroy();
    }
    
    const labels = timeSpentPerQuestion.map((_, index) => `Q${index + 1}`);
    
    window.timeChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Time (seconds)',
                data: timeSpentPerQuestion,
                backgroundColor: '#4a90e2',
                borderColor: '#357abd',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 5
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

function createDetailedResults(detailedResults) {
    const container = document.getElementById('detailedResultsContainer');
    container.innerHTML = '';
    
    detailedResults.forEach((result, index) => {
        const resultItem = document.createElement('div');
        resultItem.className = `result-item ${result.is_correct ? 'correct' : 'incorrect'}`;
        
        const userAnswerText = result.user_answer !== null 
            ? result.options[result.user_answer] 
            : 'Not answered';
        
        resultItem.innerHTML = `
            <div class="result-item-header">
                <span class="result-question">Q${index + 1}: ${result.question}</span>
                <div>
                    <span class="result-status ${result.is_correct ? 'correct' : 'incorrect'}">
                        ${result.is_correct ? '✓ Correct' : '✗ Incorrect'}
                    </span>
                    <span class="result-time">⏱ ${result.time_spent}s</span>
                </div>
            </div>
            <div class="result-answer">
                <strong>Your Answer:</strong> ${userAnswerText}
            </div>
            <div class="result-answer">
                <strong>Correct Answer:</strong> ${result.options[result.correct_answer]}
            </div>
        `;
        
        container.appendChild(resultItem);
    });
}

async function retakeQuiz() {
    try {
        // Clear any existing timers
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
        
        // Reset client-side state
        currentQuestionIndex = 0;
        currentQuestion = null;
        totalQuestions = 0;
        questionStartTime = 0;
        remainingTime = 30;
        
        // Reset quiz via PHP API
        await apiCall('reset_quiz', 'POST');
        
        // Start new quiz
        await startQuiz();
    } catch (error) {
        alert('Error retaking quiz: ' + error.message);
    }
}

async function changeSettings() {
    try {
        // Clear any existing timers
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
        
        // Reset client-side state
        currentQuestionIndex = 0;
        currentQuestion = null;
        totalQuestions = 0;
        questionStartTime = 0;
        remainingTime = 30;
        
        // Reset quiz via PHP API
        await apiCall('reset_quiz', 'POST');
        
        // Show landing page
        showSection('landingPage');
    } catch (error) {
        console.error('Error resetting quiz:', error);
        showSection('landingPage');
    }
}