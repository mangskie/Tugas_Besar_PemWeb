package listeners;

import base.DriverFactory;
import com.aventstack.extentreports.ExtentReports;
import com.aventstack.extentreports.ExtentTest;
import com.aventstack.extentreports.Status;
import org.junit.jupiter.api.extension.AfterTestExecutionCallback;
import org.junit.jupiter.api.extension.BeforeTestExecutionCallback;
import org.junit.jupiter.api.extension.ExtensionContext;
import org.openqa.selenium.WebDriver;
import reports.ExtentManager;
import utils.LoggerUtils;
import utils.ScreenshotUtils;
import utils.VideoRecorderUtils;

public class TestListener implements BeforeTestExecutionCallback, AfterTestExecutionCallback {
    private static final ThreadLocal<ExtentTest> TEST = new ThreadLocal<>();

    @Override
    public void beforeTestExecution(ExtensionContext context) {
        String testName = context.getDisplayName();
        ExtentReports extent = ExtentManager.createInstance();
        ExtentTest extentTest = extent.createTest(testName);
        TEST.set(extentTest);
        LoggerUtils.info("Starting test: " + testName);
        VideoRecorderUtils.startRecording(testName);
    }

    @Override
    public void afterTestExecution(ExtensionContext context) {
        ExtentTest extentTest = TEST.get();
        boolean isFailed = context.getExecutionException().isPresent();
        WebDriver driver = DriverFactory.getDriver();

        if (isFailed) {
            String screenshot = ScreenshotUtils.capture(driver, context.getDisplayName() + "_FAIL");
            extentTest.log(Status.FAIL, "Test failed: " + context.getExecutionException().get().getMessage());
            extentTest.addScreenCaptureFromPath(screenshot);
        } else {
            String screenshot = ScreenshotUtils.capture(driver, context.getDisplayName() + "_PASS");
            extentTest.log(Status.PASS, "Test passed");
            extentTest.addScreenCaptureFromPath(screenshot);
        }

        VideoRecorderUtils.stopRecording();
        LoggerUtils.info("Finished test: " + context.getDisplayName());
        TEST.remove();
    }
}
