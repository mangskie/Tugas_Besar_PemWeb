package tests;

import base.BaseTest;
import config.ConfigReader;
import listeners.TestListener;
import org.junit.jupiter.api.Assertions;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.extension.ExtendWith;
import pages.DashboardPage;
import pages.LoginPage;
import pages.RegisterPage;
import utils.ExcelUtils;
import utils.ScreenshotUtils;

import java.util.List;
import java.util.Map;

@ExtendWith(TestListener.class)
public class DataDrivenLoginTest extends BaseTest {

    @Test
    @DisplayName("Data driven login validation")
    void dataDrivenLoginValidation() {
        List<Map<String, String>> testData = ExcelUtils.readTestData("LoginData");
        for (Map<String, String> row : testData) {
            driver.get(ConfigReader.get("baseUrl"));
            LoginPage loginPage = new LoginPage(driver);
            String email = row.get("Email");
            String password = row.get("Password");
            String expected = row.get("ExpectedMessage");
            String scenario = row.get("Scenario");

            ScreenshotUtils.capture(driver, "before_login_" + row.get("TestCaseID"));

            if (expected.equalsIgnoreCase("Dashboard")) {
                driver.get(ConfigReader.get("baseUrl") + "/register");
                RegisterPage registerPage = new RegisterPage(driver);
                registerPage.register("Auto" + row.get("TestCaseID"), email, password);

                driver.get(ConfigReader.get("baseUrl"));
                loginPage = new LoginPage(driver);
                loginPage.enterEmail(email);
                loginPage.enterPassword(password);
                loginPage.clickLogin();
                ScreenshotUtils.capture(driver, "after_login_" + row.get("TestCaseID"));

                DashboardPage dashboardPage = new DashboardPage(driver);
                Assertions.assertTrue(dashboardPage.isEmployeePageLoaded(), scenario);
            } else if (expected.equalsIgnoreCase("Required")) {
                loginPage.enterEmail(email);
                loginPage.enterPassword(password);
                loginPage.clickLogin();
                ScreenshotUtils.capture(driver, "after_login_" + row.get("TestCaseID"));
                String validationMessage = email == null || email.isBlank()
                        ? loginPage.getEmailValidationMessage()
                        : loginPage.getPasswordValidationMessage();
                Assertions.assertFalse(validationMessage.isBlank(), scenario);
            } else {
                loginPage.enterEmail(email);
                loginPage.enterPassword(password);
                loginPage.clickLogin();
                ScreenshotUtils.capture(driver, "after_login_" + row.get("TestCaseID"));
                Assertions.assertTrue(loginPage.getErrorMessage().contains(expected), scenario);
            }
        }
    }
}
