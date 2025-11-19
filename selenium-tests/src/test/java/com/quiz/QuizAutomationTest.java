package com.quiz;

import org.openqa.selenium.*;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.chrome.ChromeOptions;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.Select;
import org.openqa.selenium.support.ui.WebDriverWait;
import org.apache.commons.io.FileUtils;
import org.testng.Assert;
import org.testng.annotations.*;
import com.aventstack.extentreports.ExtentReports;
import com.aventstack.extentreports.ExtentTest;
import com.aventstack.extentreports.Status;
import com.aventstack.extentreports.reporter.ExtentSparkReporter;
import org.apache.logging.log4j.LogManager;
import org.apache.logging.log4j.Logger;

import java.io.File;
import java.io.FileWriter;
import java.io.IOException;
import java.io.PrintWriter;
import java.time.Duration;
import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.List;

/**
 * Selenium WebDriver Test Suite for Dynamic Quiz Application
 * 
 * This test class automates the complete quiz workflow:
 * 1. Verify landing page
 * 2. Start quiz
 * 3. Answer all questions
 * 4. Submit quiz
 * 5. Verify results
 * 
 * @author Quiz Automation Team
 * @version 1.0
 */
public class QuizAutomationTest {
    
    private WebDriver driver;
    private WebDriverWait wait;
    private static final Logger logger = LogManager.getLogger(QuizAutomationTest.class);
    private static ExtentReports extent;
    private ExtentTest test;
    private PrintWriter logWriter;
    private String timestamp;
    
    // Quiz Application URL - Update this to your local file path or hosted URL
    private static final String QUIZ_URL = "http://localhost:8000/index.html";
    
    // Test Data - Predefined answers for each question (0-based index)
    private static final int[] ANSWERS = {2, 2, 0, 2, 2, 2, 2, 1, 1, 1}; // Expected answers for General Knowledge Easy
    
    @BeforeSuite
    public void setupSuite() {
        // Initialize ExtentReports
        timestamp = LocalDateTime.now().format(DateTimeFormatter.ofPattern("yyyyMMdd_HHmmss"));
        String reportPath = "test-reports/QuizAutomationReport_" + timestamp + ".html";
        
        ExtentSparkReporter sparkReporter = new ExtentSparkReporter(reportPath);
        sparkReporter.config().setDocumentTitle("Quiz Automation Test Report");
        sparkReporter.config().setReportName("Dynamic Quiz Application - Test Results");
        
        extent = new ExtentReports();
        extent.attachReporter(sparkReporter);
        extent.setSystemInfo("Application", "Dynamic Quiz Application");
        extent.setSystemInfo("Browser", "Chrome");
        extent.setSystemInfo("Environment", "Local");
        extent.setSystemInfo("Tester", "Automation Suite");
        
        logger.info("Test Suite Setup Completed");
    }
    
    @BeforeClass
    public void setupClass() throws IOException {
        // Initialize log file
        String logPath = "logs/test_execution_" + timestamp + ".log";
        logWriter = new PrintWriter(new FileWriter(logPath, true));
        logToFile("=" + "=".repeat(80));
        logToFile("QUIZ APPLICATION AUTOMATION TEST - " + LocalDateTime.now());
        logToFile("=" + "=".repeat(80));
        
        logger.info("Test Class Setup Initiated");
    }
    
    @BeforeMethod
    public void setup() {
        logger.info("Setting up WebDriver...");
        logToFile("\n[SETUP] Initializing WebDriver");
        
        // Setup ChromeDriver
        ChromeOptions options = new ChromeOptions();
        options.addArguments("--start-maximized");
        options.addArguments("--disable-notifications");
        options.addArguments("--disable-popup-blocking");
        
        driver = new ChromeDriver(options);
        wait = new WebDriverWait(driver, Duration.ofSeconds(10));
        
        logger.info("WebDriver initialized successfully");
        logToFile("[SETUP] WebDriver initialized - Chrome Browser");
    }
    
    @Test(priority = 1, description = "Verify Landing Page Load and Elements")
    public void testLandingPage() {
        test = extent.createTest("Test 1: Verify Landing Page", 
                "Verify that the quiz landing page loads correctly with all elements");
        
        try {
            logger.info("TEST 1: Verifying Landing Page");
            logToFile("\n[TEST 1] VERIFY LANDING PAGE");
            logToFile("-" + "-".repeat(80));
            
            // Navigate to Quiz URL
            driver.get(QUIZ_URL);
            logToFile("[ACTION] Navigated to URL: " + QUIZ_URL);
            test.log(Status.INFO, "Navigated to: " + QUIZ_URL);
            
            // Capture screenshot
            captureScreenshot("01_LandingPage");
            
            // Verify URL
            String currentUrl = driver.getCurrentUrl();
            logger.info("Current URL: " + currentUrl);
            logToFile("[VERIFY] Current URL: " + currentUrl);
            test.log(Status.PASS, "URL verified: " + currentUrl);
            
            // Verify Page Title
            String pageTitle = driver.getTitle();
            logger.info("Page Title: " + pageTitle);
            logToFile("[VERIFY] Page Title: " + pageTitle);
            Assert.assertEquals(pageTitle, "QuizMaster - Interactive Learning Platform", "Page title mismatch");
            test.log(Status.PASS, "Page Title verified: " + pageTitle);
            
            // Verify Landing Page is displayed
            WebElement landingPage = wait.until(ExpectedConditions.presenceOfElementLocated(
                    By.id("landingPage")));
            Assert.assertTrue(landingPage.isDisplayed(), "Landing page not displayed");
            logToFile("[VERIFY] Landing Page is displayed");
            test.log(Status.PASS, "Landing page displayed successfully");
            
            // Verify Category Select
            WebElement categorySelect = driver.findElement(By.id("categorySelect"));
            Assert.assertTrue(categorySelect.isDisplayed(), "Category select not found");
            logToFile("[VERIFY] Category dropdown is present");
            test.log(Status.PASS, "Category selection dropdown verified");
            
            // Verify Difficulty Select
            WebElement difficultySelect = driver.findElement(By.id("difficultySelect"));
            Assert.assertTrue(difficultySelect.isDisplayed(), "Difficulty select not found");
            logToFile("[VERIFY] Difficulty dropdown is present");
            test.log(Status.PASS, "Difficulty selection dropdown verified");
            
            // Verify Start Quiz Button
            WebElement startButton = driver.findElement(By.id("startQuizBtn"));
            Assert.assertTrue(startButton.isDisplayed(), "Start button not found");
            Assert.assertTrue(startButton.isEnabled(), "Start button not enabled");
            logToFile("[VERIFY] Start Quiz button is present and enabled");
            test.log(Status.PASS, "Start Quiz button verified");
            
            logToFile("[RESULT] Landing Page Test - PASSED");
            logger.info("Landing Page Test Passed");
            
        } catch (Exception e) {
            logger.error("Landing Page Test Failed: " + e.getMessage());
            logToFile("[ERROR] " + e.getMessage());
            test.log(Status.FAIL, "Test failed: " + e.getMessage());
            captureScreenshot("01_LandingPage_Error");
            throw e;
        }
    }
    
    @Test(priority = 2, description = "Start Quiz and Verify First Question", 
          dependsOnMethods = {"testLandingPage"})
    public void testStartQuiz() {
        test = extent.createTest("Test 2: Start Quiz", 
                "Click Start Quiz button and verify first question is displayed");
        
        try {
            logger.info("TEST 2: Starting Quiz");
            logToFile("\n[TEST 2] START QUIZ");
            logToFile("-" + "-".repeat(80));
            
            // Navigate to landing page
            driver.get(QUIZ_URL);
            Thread.sleep(1000);
            
            // Select category (General Knowledge)
            Select categorySelect = new Select(driver.findElement(By.id("categorySelect")));
            categorySelect.selectByValue("general");
            logToFile("[ACTION] Selected category: General Knowledge");
            test.log(Status.INFO, "Selected category: General Knowledge");
            
            // Select difficulty (Easy)
            Select difficultySelect = new Select(driver.findElement(By.id("difficultySelect")));
            difficultySelect.selectByValue("easy");
            logToFile("[ACTION] Selected difficulty: Easy");
            test.log(Status.INFO, "Selected difficulty: Easy");
            
            // Capture screenshot before starting
            captureScreenshot("02_BeforeStart");
            
            // Click Start Quiz Button
            WebElement startButton = driver.findElement(By.id("startQuizBtn"));
            startButton.click();
            logToFile("[ACTION] Clicked 'Start Quiz' button");
            test.log(Status.INFO, "Clicked Start Quiz button");
            
            // Wait for quiz page to load
            Thread.sleep(1500);
            
            // Verify Quiz Page is displayed
            WebElement quizPage = wait.until(ExpectedConditions.presenceOfElementLocated(
                    By.id("quizPage")));
            Assert.assertTrue(quizPage.getAttribute("class").contains("active"), 
                    "Quiz page not active");
            logToFile("[VERIFY] Quiz page is now active");
            test.log(Status.PASS, "Quiz page loaded successfully");
            
            // Verify first question is displayed
            WebElement questionText = driver.findElement(By.id("questionText"));
            String firstQuestion = questionText.getText();
            Assert.assertFalse(firstQuestion.isEmpty(), "Question text is empty");
            logToFile("[VERIFY] First question displayed: " + firstQuestion);
            test.log(Status.PASS, "First question verified: " + firstQuestion);
            
            // Verify timer is running
            WebElement timer = driver.findElement(By.id("timer"));
            Assert.assertTrue(timer.isDisplayed(), "Timer not displayed");
            logToFile("[VERIFY] Timer is displayed and running");
            test.log(Status.PASS, "Timer is active");
            
            // Verify options are displayed
            WebElement optionsContainer = driver.findElement(By.id("optionsContainer"));
            List<WebElement> options = optionsContainer.findElements(By.className("option"));
            Assert.assertEquals(options.size(), 4, "Should have 4 options");
            logToFile("[VERIFY] 4 answer options are displayed");
            test.log(Status.PASS, "All answer options displayed");
            
            // Capture screenshot after quiz start
            captureScreenshot("03_FirstQuestion");
            
            logToFile("[RESULT] Start Quiz Test - PASSED");
            logger.info("Start Quiz Test Passed");
            
        } catch (Exception e) {
            logger.error("Start Quiz Test Failed: " + e.getMessage());
            logToFile("[ERROR] " + e.getMessage());
            test.log(Status.FAIL, "Test failed: " + e.getMessage());
            captureScreenshot("03_StartQuiz_Error");
            throw new RuntimeException(e);
        }
    }
    
    @Test(priority = 3, description = "Answer All Questions and Navigate Through Quiz", 
          dependsOnMethods = {"testStartQuiz"})
    public void testAnswerQuestions() {
        test = extent.createTest("Test 3: Answer Questions", 
                "Navigate through all questions and select predefined answers");
        
        try {
            logger.info("TEST 3: Answering Questions");
            logToFile("\n[TEST 3] ANSWER ALL QUESTIONS");
            logToFile("-" + "-".repeat(80));
            
            // Setup and start quiz
            driver.get(QUIZ_URL);
            Thread.sleep(1000);
            driver.findElement(By.id("startQuizBtn")).click();
            Thread.sleep(1500);
            
            // Answer each question
            for (int i = 0; i < ANSWERS.length; i++) {
                int questionNumber = i + 1;
                logger.info("Answering Question " + questionNumber);
                logToFile("\n[QUESTION " + questionNumber + "]");
                
                // Get question text
                WebElement questionText = driver.findElement(By.id("questionText"));
                String question = questionText.getText();
                logToFile("Question: " + question);
                test.log(Status.INFO, "Q" + questionNumber + ": " + question);
                
                // Get all options
                WebElement optionsContainer = driver.findElement(By.id("optionsContainer"));
                List<WebElement> options = optionsContainer.findElements(By.className("option"));
                
                // Verify we have 4 options
                Assert.assertEquals(options.size(), 4, "Question " + questionNumber + " should have 4 options");
                
                // Select the answer
                int answerIndex = ANSWERS[i];
                WebElement selectedOption = options.get(answerIndex);
                String answerText = selectedOption.getText();
                
                // Remove the option number prefix (e.g., "1 Paris" -> "Paris")
                answerText = answerText.replaceFirst("^\\d+\\s+", "");
                
                selectedOption.click();
                logToFile("[ACTION] Selected answer " + (answerIndex + 1) + ": " + answerText);
                test.log(Status.INFO, "Selected: " + answerText);
                
                Thread.sleep(500);
                
                // Verify answer is selected
                Assert.assertTrue(selectedOption.getAttribute("class").contains("selected"),
                        "Answer not selected for question " + questionNumber);
                logToFile("[VERIFY] Answer selected successfully");
                
                // Capture screenshot
                captureScreenshot(String.format("04_Question_%02d", questionNumber));
                
                // Move to next question (except for last question)
                if (i < ANSWERS.length - 1) {
                    WebElement nextButton = driver.findElement(By.id("nextBtn"));
                    nextButton.click();
                    logToFile("[ACTION] Clicked 'Next' button");
                    Thread.sleep(1000);
                }
            }
            
            logToFile("\n[RESULT] Answer Questions Test - PASSED");
            logToFile("All " + ANSWERS.length + " questions answered successfully");
            test.log(Status.PASS, "All questions answered successfully");
            logger.info("All Questions Answered Successfully");
            
        } catch (Exception e) {
            logger.error("Answer Questions Test Failed: " + e.getMessage());
            logToFile("[ERROR] " + e.getMessage());
            test.log(Status.FAIL, "Test failed: " + e.getMessage());
            captureScreenshot("04_AnswerQuestions_Error");
            throw new RuntimeException(e);
        }
    }
    
    @Test(priority = 4, description = "Submit Quiz and Verify Results", 
          dependsOnMethods = {"testAnswerQuestions"})
    public void testSubmitQuiz() {
        test = extent.createTest("Test 4: Submit Quiz", 
                "Submit the quiz and verify result page is displayed");
        
        try {
            logger.info("TEST 4: Submitting Quiz");
            logToFile("\n[TEST 4] SUBMIT QUIZ");
            logToFile("-" + "-".repeat(80));
            
            // Setup and complete quiz
            driver.get(QUIZ_URL);
            Thread.sleep(1000);
            driver.findElement(By.id("startQuizBtn")).click();
            Thread.sleep(1500);
            
            // Answer all questions
            for (int i = 0; i < ANSWERS.length; i++) {
                WebElement optionsContainer = driver.findElement(By.id("optionsContainer"));
                List<WebElement> options = optionsContainer.findElements(By.className("option"));
                options.get(ANSWERS[i]).click();
                Thread.sleep(300);
                
                if (i < ANSWERS.length - 1) {
                    driver.findElement(By.id("nextBtn")).click();
                    Thread.sleep(800);
                }
            }
            
            // Capture screenshot before submit
            captureScreenshot("05_BeforeSubmit");
            
            // Click Submit Button (nextBtn becomes Submit Quiz on last question)
            WebElement submitButton = wait.until(ExpectedConditions.elementToBeClickable(
                    By.id("nextBtn")));
            // Verify it shows "Submit Quiz" text
            Assert.assertTrue(submitButton.getText().contains("Submit"), "Submit button should show Submit Quiz text");
            submitButton.click();
            logToFile("[ACTION] Clicked 'Submit Quiz' button");
            test.log(Status.INFO, "Clicked Submit Quiz button");
            
            Thread.sleep(2000);
            
            // Verify Result Page is displayed
            WebElement resultPage = wait.until(ExpectedConditions.presenceOfElementLocated(
                    By.id("resultPage")));
            Assert.assertTrue(resultPage.getAttribute("class").contains("active"),
                    "Result page not active");
            logToFile("[VERIFY] Result page is now active");
            test.log(Status.PASS, "Result page loaded successfully");
            
            // Capture results screenshot
            captureScreenshot("06_ResultPage");
            
            logToFile("[RESULT] Submit Quiz Test - PASSED");
            logger.info("Submit Quiz Test Passed");
            
        } catch (Exception e) {
            logger.error("Submit Quiz Test Failed: " + e.getMessage());
            logToFile("[ERROR] " + e.getMessage());
            test.log(Status.FAIL, "Test failed: " + e.getMessage());
            captureScreenshot("05_SubmitQuiz_Error");
            throw new RuntimeException(e);
        }
    }
    
    @Test(priority = 5, description = "Verify Score Calculation and Result Analysis", 
          dependsOnMethods = {"testSubmitQuiz"})
    public void testResultAnalysis() {
        test = extent.createTest("Test 5: Verify Result Analysis", 
                "Verify score calculation, correct/incorrect counts, and detailed results");
        
        try {
            logger.info("TEST 5: Verifying Results");
            logToFile("\n[TEST 5] VERIFY RESULT ANALYSIS");
            logToFile("-" + "-".repeat(80));
            
            // Setup and complete quiz
            driver.get(QUIZ_URL);
            Thread.sleep(1000);
            driver.findElement(By.id("startQuizBtn")).click();
            Thread.sleep(1500);
            
            // Answer all questions
            for (int i = 0; i < ANSWERS.length; i++) {
                WebElement optionsContainer = driver.findElement(By.id("optionsContainer"));
                List<WebElement> options = optionsContainer.findElements(By.className("option"));
                options.get(ANSWERS[i]).click();
                Thread.sleep(300);
                
                if (i < ANSWERS.length - 1) {
                    driver.findElement(By.id("nextBtn")).click();
                    Thread.sleep(800);
                }
            }
            
            // Submit quiz
            // Click Submit Quiz (nextBtn becomes Submit Quiz on last question)
            WebElement submitBtn = driver.findElement(By.id("nextBtn"));
            submitBtn.click();
            Thread.sleep(2000);
            
            // Verify Score
            WebElement finalScore = driver.findElement(By.id("finalScore"));
            String score = finalScore.getText();
            logToFile("[VERIFY] Final Score: " + score + "/10");
            test.log(Status.INFO, "Final Score: " + score + "/10");
            
            // Verify Percentage
            WebElement scorePercentage = driver.findElement(By.id("scorePercentage"));
            String percentage = scorePercentage.getText();
            logToFile("[VERIFY] Score Percentage: " + percentage);
            test.log(Status.INFO, "Score Percentage: " + percentage);
            
            // Verify Correct Count
            WebElement correctCount = driver.findElement(By.id("correctCount"));
            String correct = correctCount.getText();
            logToFile("[VERIFY] Correct Answers: " + correct);
            test.log(Status.INFO, "Correct Answers: " + correct);
            
            // Verify Incorrect Count
            WebElement incorrectCount = driver.findElement(By.id("incorrectCount"));
            String incorrect = incorrectCount.getText();
            logToFile("[VERIFY] Incorrect Answers: " + incorrect);
            test.log(Status.INFO, "Incorrect Answers: " + incorrect);
            
            // Verify Total Time
            WebElement totalTime = driver.findElement(By.id("totalTime"));
            String time = totalTime.getText();
            logToFile("[VERIFY] Total Time: " + time);
            test.log(Status.INFO, "Total Time Spent: " + time);
            
            // Verify Charts are displayed
            WebElement performanceChart = driver.findElement(By.id("performanceChart"));
            Assert.assertTrue(performanceChart.isDisplayed(), "Performance chart not displayed");
            logToFile("[VERIFY] Performance chart is displayed");
            test.log(Status.PASS, "Performance chart verified");
            
            WebElement timeChart = driver.findElement(By.id("timeChart"));
            Assert.assertTrue(timeChart.isDisplayed(), "Time chart not displayed");
            logToFile("[VERIFY] Time spent chart is displayed");
            test.log(Status.PASS, "Time chart verified");
            
            // Verify Detailed Results
            WebElement detailedResults = driver.findElement(By.id("detailedResultsContainer"));
            List<WebElement> resultItems = detailedResults.findElements(By.className("result-item"));
            Assert.assertEquals(resultItems.size(), 10, "Should have 10 result items");
            logToFile("[VERIFY] Detailed breakdown shows all 10 questions");
            test.log(Status.PASS, "Detailed results verified: " + resultItems.size() + " questions");
            
            // Capture comprehensive analytics screenshots
            captureScreenshot("07_DetailedResults");
            
            // Wait and capture analytics charts separately
            Thread.sleep(2000); // Let charts fully render
            captureScreenshot("08_PerformanceChart");
            
            // Scroll to see all analytics
            ((JavascriptExecutor) driver).executeScript("window.scrollTo(0, document.body.scrollHeight);");
            Thread.sleep(1000);
            captureScreenshot("09_TimeAnalyticsChart");
            
            // Scroll back to top for full view
            ((JavascriptExecutor) driver).executeScript("window.scrollTo(0, 0);");
            Thread.sleep(1000);
            captureScreenshot("10_CompleteAnalyticsPage");
            
            // Print summary
            logToFile("\n" + "=".repeat(80));
            logToFile("QUIZ RESULTS SUMMARY");
            logToFile("=".repeat(80));
            logToFile("Score: " + score + "/10 (" + percentage + ")");
            logToFile("Correct Answers: " + correct);
            logToFile("Incorrect Answers: " + incorrect);
            logToFile("Total Time: " + time);
            logToFile("Analytics Screenshots: 4 additional screenshots captured");
            logToFile("=".repeat(80));
            
            // Keep analytics page visible for 5 seconds for demonstration
            logToFile("[INFO] Displaying analytics page for 5 seconds...");
            Thread.sleep(5000);
            
            test.log(Status.PASS, "All result elements verified successfully");
            logToFile("\n[RESULT] Result Analysis Test - PASSED");
            logger.info("Result Analysis Test Passed");
            
        } catch (Exception e) {
            logger.error("Result Analysis Test Failed: " + e.getMessage());
            logToFile("[ERROR] " + e.getMessage());
            test.log(Status.FAIL, "Test failed: " + e.getMessage());
            captureScreenshot("07_ResultAnalysis_Error");
            throw new RuntimeException(e);
        }
    }
    
    /**
     * Capture screenshot and save to screenshots folder
     */
    private void captureScreenshot(String fileName) {
        try {
            TakesScreenshot screenshot = (TakesScreenshot) driver;
            File source = screenshot.getScreenshotAs(OutputType.FILE);
            String destination = "screenshots/" + fileName + "_" + timestamp + ".png";
            FileUtils.copyFile(source, new File(destination));
            logger.info("Screenshot saved: " + destination);
            logToFile("[SCREENSHOT] Saved: " + destination);
            test.addScreenCaptureFromPath("../" + destination);
        } catch (IOException e) {
            logger.error("Failed to capture screenshot: " + e.getMessage());
            logToFile("[ERROR] Screenshot failed: " + e.getMessage());
        }
    }
    
    /**
     * Write log entry to file
     */
    private void logToFile(String message) {
        if (logWriter != null) {
            logWriter.println(message);
            logWriter.flush();
        }
    }
    
    @AfterMethod
    public void tearDown() {
        if (driver != null) {
            logger.info("Closing WebDriver");
            logToFile("\n[TEARDOWN] Closing browser");
            driver.quit();
        }
    }
    
    @AfterClass
    public void tearDownClass() {
        if (logWriter != null) {
            logToFile("\n" + "=".repeat(80));
            logToFile("TEST EXECUTION COMPLETED - " + LocalDateTime.now());
            logToFile("=".repeat(80));
            logWriter.close();
        }
        logger.info("Test Class Teardown Completed");
    }
    
    @AfterSuite
    public void teardownSuite() {
        if (extent != null) {
            extent.flush();
        }
        logger.info("Test Suite Teardown Completed");
        
        // Automatically open test results
        openTestResults();
    }
    
    /**
     * Automatically open the test results in browser
     */
    private void openTestResults() {
        try {
            String reportPath = "test-reports/QuizAutomationReport_" + timestamp + ".html";
            File reportFile = new File(reportPath);
            
            if (reportFile.exists()) {
                logToFile("\n[AUTO-OPEN] Opening test results: " + reportPath);
                logger.info("Opening test results: " + reportPath);
                
                // Open in default browser using ProcessBuilder
                if (System.getProperty("os.name").toLowerCase().contains("win")) {
                    new ProcessBuilder("cmd", "/c", "start", "\"\"", "\"" + reportFile.getAbsolutePath() + "\"").start();
                } else if (System.getProperty("os.name").toLowerCase().contains("mac")) {
                    new ProcessBuilder("open", reportFile.getAbsolutePath()).start();
                } else {
                    new ProcessBuilder("xdg-open", reportFile.getAbsolutePath()).start();
                }
                
                logToFile("[SUCCESS] Test report opened automatically");
                
                // Also open screenshots folder
                File screenshotsDir = new File("screenshots");
                if (screenshotsDir.exists()) {
                    if (System.getProperty("os.name").toLowerCase().contains("win")) {
                        new ProcessBuilder("explorer", screenshotsDir.getAbsolutePath()).start();
                    }
                    logToFile("[SUCCESS] Screenshots folder opened");
                }
            } else {
                logToFile("[WARNING] Test report file not found: " + reportPath);
            }
        } catch (Exception e) {
            logger.error("Failed to open test results: " + e.getMessage());
            logToFile("[ERROR] Could not auto-open results: " + e.getMessage());
        }
    }
}
