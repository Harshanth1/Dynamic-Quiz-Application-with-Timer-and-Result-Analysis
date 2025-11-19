# Dynamic Quiz Application with Timer and Result Analysis

## 🎯 Project Overview

A comprehensive web-based quiz application built with PHP, HTML, CSS, and JavaScript, featuring dynamic question loading, countdown timers, and detailed result analysis. The project includes automated testing using Selenium WebDriver for complete end-to-end validation.

## 📋 Table of Contents

- [Features](#features)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Installation & Setup](#installation--setup)
- [Usage Guide](#usage-guide)
- [Testing](#testing)
- [API Documentation](#api-documentation)
- [Development Guidelines](#development-guidelines)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### Core Functionality
- **Multi-Category Quizzes**: General Knowledge, Science, History, Geography, Technology
- **Difficulty Levels**: Easy, Medium, Hard with varying question complexity
- **Dynamic Question Loading**: AJAX-based question fetching without page refreshes
- **Countdown Timer**: 30-second timer per question with auto-submit functionality
- **Responsive Design**: Optimized for desktop, tablet, and mobile devices

### Advanced Features
- **Real-time Score Calculation**: JavaScript-based scoring system
- **Detailed Result Analysis**: Charts showing time spent per question and performance metrics
- **Progress Tracking**: Visual progress indicators and question navigation
- **Session Management**: PHP session handling for quiz state persistence
- **Interactive UI**: Modern, user-friendly interface with smooth animations

### Analytics & Reporting
- **Performance Charts**: Visual representation using Chart.js
- **Time Analysis**: Per-question time tracking and analysis
- **Score Breakdown**: Correct/incorrect answer statistics
- **Result Export**: Detailed result summary with performance metrics

## 🛠 Technology Stack

### Frontend
- **HTML5**: Semantic markup and modern web standards
- **CSS3**: Flexbox, Grid, animations, and responsive design
- **JavaScript (ES6+)**: Async/await, modules, DOM manipulation
- **Chart.js**: Data visualization library for result charts

### Backend
- **PHP 8.0+**: Server-side logic and API endpoints
- **Session Management**: PHP sessions for state persistence
- **JSON API**: RESTful API design for frontend-backend communication

### Testing Framework
- **Selenium WebDriver**: Automated browser testing
- **TestNG**: Test framework for structured test execution
- **Maven**: Build automation and dependency management
- **ExtentReports**: Comprehensive test reporting
- **Log4j2**: Logging framework for test execution logs

### Development Tools
- **Chrome DevTools**: Debugging and performance analysis
- **VS Code**: Primary IDE with extensions
- **Git**: Version control system
- **Apache/Nginx**: Local development server

## 📁 Project Structure

```
Dynamic Quiz Application/
├── index.html                 # Main application entry point
├── README.md                  # Project documentation
├── run_tests.bat             # Windows test runner script
├── run_tests.sh              # Linux/Mac test runner script
│
├── css/
│   └── style.css             # Application styles and responsive design
│
├── js/
│   └── quiz_php.js           # Frontend JavaScript logic
│
├── php/
│   ├── api.php               # Main API endpoint handler
│   ├── config.php            # Configuration settings
│   ├── quiz_data.php         # Question database and logic
│   └── test_php.php          # PHP unit tests
│
├── php-server/               # Portable PHP server
│   ├── php.ini               # PHP configuration
│   └── [PHP runtime files]
│
├── selenium-tests/           # Automated testing suite
│   ├── pom.xml              # Maven configuration
│   ├── testng.xml           # TestNG suite configuration
│   ├── RUNNING_TESTS.md     # Testing documentation
│   ├── src/
│   │   └── test/java/com/quiz/
│   │       └── QuizAutomationTest.java  # Main test class
│   ├── target/              # Build output
│   ├── test-reports/        # Generated test reports
│   ├── screenshots/         # Test screenshots
│   └── logs/               # Test execution logs
│
└── images/                  # Application assets
```

## 🚀 Installation & Setup

### Prerequisites
- **PHP 8.0+** with extensions: json, session, mbstring
- **Web Server** (Apache/Nginx) or use included portable PHP server
- **Java 11+** for Selenium tests
- **Maven 3.6+** for test dependency management
- **Chrome Browser** with ChromeDriver for automated testing

### Quick Start

1. **Clone the Repository**
   ```bash
   git clone [your-repository-url]
   cd "Dynamic Quiz Application with Timer and Result Analysis_V1"
   ```

2. **Start the Application**
   
   **Option A: Using Portable PHP Server (Recommended)**
   ```bash
   # Windows
   run_tests.bat
   
   # Linux/Mac
   chmod +x run_tests.sh
   ./run_tests.sh
   ```
   
   **Option B: Using Local Web Server**
   ```bash
   # PHP built-in server
   php -S localhost:8000
   
   # Or configure Apache/Nginx to serve from project directory
   ```

3. **Access the Application**
   - Open your browser and navigate to `http://localhost:8000`
   - The landing page should load with quiz category and difficulty options

### Configuration

#### PHP Configuration (`php/config.php`)
```php
<?php
// Database settings (if using database in future)
define('DB_HOST', 'localhost');
define('DB_NAME', 'quiz_app');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Application settings
define('QUESTIONS_PER_QUIZ', 10);
define('TIME_PER_QUESTION', 30); // seconds
define('PASSING_SCORE', 70); // percentage
?>
```

#### Test Configuration (`selenium-tests/config.properties.template`)
```properties
# Browser Configuration
browser.name=chrome
browser.headless=false
browser.window.width=1920
browser.window.height=1080

# Application URLs
app.base.url=http://localhost:8000
app.quiz.url=http://localhost:8000/index.html

# Test Configuration
test.timeout=30
test.implicit.wait=10
test.page.load.timeout=60

# Reporting
report.output.directory=test-reports
screenshot.directory=screenshots
log.directory=logs
```

## 📚 Usage Guide

### Starting a Quiz

1. **Select Quiz Parameters**
   - Choose category: General Knowledge, Science, History, Geography, or Technology
   - Select difficulty: Easy, Medium, or Hard
   - Click "Start Quiz" button

2. **Taking the Quiz**
   - Read each question carefully
   - Select your answer from multiple choices
   - Monitor the 30-second countdown timer
   - Use navigation buttons to move between questions
   - Submit when ready or timer expires

3. **Viewing Results**
   - Detailed score breakdown
   - Time spent per question analysis
   - Performance charts and statistics
   - Option to retake quiz with different settings

### Navigation Features

- **Progress Bar**: Shows completion percentage
- **Question Counter**: Current question number and total
- **Timer Display**: Countdown with visual indicators
- **Answer Selection**: Radio button interface with hover effects
- **Submit Controls**: Clear submit and navigation buttons

## 🧪 Testing

### Automated Test Suite

The project includes comprehensive Selenium WebDriver tests that validate:

1. **Landing Page Verification**
   - URL and title validation
   - UI element presence and functionality
   - Category and difficulty selection

2. **Quiz Flow Testing**
   - Question loading and display
   - Timer functionality
   - Answer selection and submission
   - Navigation between questions

3. **Result Analysis Validation**
   - Score calculation accuracy
   - Result page elements
   - Chart rendering and data accuracy

### Running Tests

#### Prerequisites
```bash
# Install Maven dependencies
cd selenium-tests
mvn clean install
```

#### Execute Test Suite
```bash
# Run all tests with reporting
mvn clean test

# Run specific test class
mvn test -Dtest=QuizAutomationTest

# Run with custom browser
mvn test -Dbrowser=chrome

# Generate reports only
mvn surefire-report:report
```

#### Test Reports

After test execution, reports are generated in:
- `selenium-tests/target/surefire-reports/` - TestNG HTML reports
- `selenium-tests/test-reports/` - Custom ExtentReports
- `selenium-tests/screenshots/` - Test screenshots
- `selenium-tests/logs/` - Detailed execution logs

### Manual Testing Checklist

#### Functional Testing
- [ ] Landing page loads correctly
- [ ] Category selection works
- [ ] Difficulty selection works
- [ ] Start quiz button functional
- [ ] Questions display properly
- [ ] Timer countdown works
- [ ] Answer selection responsive
- [ ] Question navigation works
- [ ] Auto-submit on timer expiry
- [ ] Results calculation accurate
- [ ] Charts render correctly

#### Cross-Browser Testing
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)

#### Responsive Testing
- [ ] Desktop (1920x1080)
- [ ] Tablet (768x1024)
- [ ] Mobile (375x667)

## 📖 API Documentation

### Base URL
```
http://localhost:8000/php/api.php
```

### Endpoints

#### Start Quiz
```http
POST /php/api.php?action=start_quiz
Content-Type: application/json

{
    "category": "general",
    "difficulty": "easy"
}

Response:
{
    "success": true,
    "total_questions": 10,
    "quiz_id": "unique_session_id"
}
```

#### Get Question
```http
GET /php/api.php?action=get_question&question_index=0

Response:
{
    "success": true,
    "question": {
        "id": 1,
        "text": "What is the capital of France?",
        "options": ["London", "Berlin", "Paris", "Madrid"],
        "category": "general",
        "difficulty": "easy"
    },
    "question_number": 1,
    "total_questions": 10
}
```

#### Save Answer
```http
POST /php/api.php?action=save_answer
Content-Type: application/json

{
    "question_index": 0,
    "selected_answer": 2,
    "time_taken": 15
}

Response:
{
    "success": true,
    "message": "Answer saved successfully"
}
```

#### Submit Quiz
```http
POST /php/api.php?action=submit_quiz

Response:
{
    "success": true,
    "score": 8,
    "total_questions": 10,
    "percentage": 80,
    "time_analysis": [...],
    "question_results": [...]
}
```

### Error Handling

All API endpoints return standardized error responses:

```json
{
    "success": false,
    "error": "Error message description",
    "error_code": "ERROR_CODE"
}
```

Common error codes:
- `INVALID_ACTION` - Unknown API action
- `MISSING_PARAMETERS` - Required parameters missing
- `INVALID_SESSION` - Session expired or invalid
- `QUESTION_NOT_FOUND` - Question index out of range

## 🔧 Development Guidelines

### Code Style

#### JavaScript
- Use ES6+ features (const, let, arrow functions, async/await)
- Follow camelCase naming convention
- Use JSDoc comments for functions
- Implement proper error handling

```javascript
/**
 * Fetches quiz question from API
 * @param {number} questionIndex - Index of question to fetch
 * @returns {Promise<Object>} Question data object
 */
async function fetchQuestion(questionIndex) {
    try {
        const response = await apiCall('get_question', 'GET', { question_index: questionIndex });
        return response;
    } catch (error) {
        console.error('Failed to fetch question:', error);
        throw error;
    }
}
```

#### PHP
- Follow PSR-12 coding standards
- Use type declarations where possible
- Implement proper error handling and logging
- Use prepared statements for database queries (future enhancement)

```php
<?php
/**
 * Handles quiz submission and calculates results
 * 
 * @return void
 */
function handleSubmitQuiz(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(['error' => 'Method not allowed'], 405);
        return;
    }
    
    // Implementation...
}
```

#### CSS
- Use BEM naming methodology
- Implement mobile-first responsive design
- Use CSS custom properties for theming
- Minimize use of !important

```css
/* BEM Example */
.quiz-question {
    /* Block */
}

.quiz-question__text {
    /* Element */
}

.quiz-question--highlighted {
    /* Modifier */
}
```

### Performance Optimization

#### Frontend
- Minimize DOM manipulations
- Use event delegation for dynamic content
- Implement lazy loading for images
- Optimize JavaScript bundle size

#### Backend
- Cache frequently accessed data
- Optimize database queries (future enhancement)
- Implement proper session management
- Use appropriate HTTP status codes

### Security Considerations

#### Input Validation
- Validate all user inputs on both client and server side
- Sanitize data before processing
- Implement CSRF protection
- Use parameterized queries

#### Session Security
- Implement session timeout
- Regenerate session IDs
- Use secure session configuration
- Implement proper logout functionality

## 🤝 Contributing

### Getting Started
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Commit your changes (`git commit -m 'Add amazing feature'`)
7. Push to the branch (`git push origin feature/amazing-feature`)
8. Open a Pull Request

### Pull Request Guidelines
- Provide clear description of changes
- Include relevant tests
- Update documentation as needed
- Ensure code follows project style guidelines
- Test across different browsers and devices

### Issue Reporting
When reporting issues, please include:
- Detailed description of the problem
- Steps to reproduce
- Expected vs actual behavior
- Browser and OS information
- Screenshots or screen recordings if applicable

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support and questions:
- Create an issue in the GitHub repository
- Check existing documentation and FAQ
- Review test reports for debugging information

## 🎉 Acknowledgments

- Chart.js library for data visualization
- Selenium WebDriver community
- TestNG framework contributors
- Modern web development best practices

---

**Built with ❤️ for interactive learning and assessment**

*Last Updated: November 2024*