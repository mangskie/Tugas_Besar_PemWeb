package base;

import config.ConfigReader;
import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.extension.ExtendWith;
import org.openqa.selenium.WebDriver;
import reports.ExtentManager;
import com.aventstack.extentreports.ExtentTest;
import utils.LoggerUtils;

@ExtendWith(base.Hooks.class)
public abstract class BaseTest {
    protected WebDriver driver;
    protected ExtentTest extentTest;

    @BeforeEach
    protected void setUp() {
        driver = DriverFactory.getDriver();
        driver.get(ConfigReader.get("baseUrl"));
        LoggerUtils.info("Navigated to " + ConfigReader.get("baseUrl"));
    }

    @AfterEach
    protected void tearDown() {
        DriverFactory.quitDriver();
        LoggerUtils.info("WebDriver instance closed");
    }
}
