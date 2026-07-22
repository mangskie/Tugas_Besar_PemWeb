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
import utils.ScreenshotUtils;

@ExtendWith(TestListener.class)
public class LoginTest extends BaseTest {

    @Test
    @DisplayName("Valid login should navigate to employee listing")
    void validLoginNavigatesToDashboard() {
        String email = "automation+" + System.currentTimeMillis() + "@example.com";
        String password = "Password123!";
        String username = "AutomationUser";

        driver.get(ConfigReader.get("baseUrl") + "/register");
        RegisterPage registerPage = new RegisterPage(driver);
        registerPage.register(username, email, password);

        driver.get(ConfigReader.get("baseUrl") + "/login");
        LoginPage loginPage = new LoginPage(driver);
        loginPage.enterEmail(email);
        loginPage.enterPassword(password);
        ScreenshotUtils.capture(driver, "before_click_login");
        loginPage.clickLogin();
        DashboardPage dashboardPage = new DashboardPage(driver);
        ScreenshotUtils.capture(driver, "after_login_submit");

        Assertions.assertTrue(dashboardPage.isEmployeePageLoaded(), "Expected employee listing page after login");
        Assertions.assertEquals("Tambah Karyawan", dashboardPage.getEmployeePageActionText(), "Expected add-employee button after login");
    }

    @Test
    @DisplayName("Invalid login should display error message")
    void invalidLoginDisplaysErrorMessage() {
        LoginPage loginPage = new LoginPage(driver);
        loginPage.enterEmail("wronguser@example.com");
        loginPage.enterPassword("wrongpassword");
        ScreenshotUtils.capture(driver, "before_click_login_invalid");
        loginPage.clickLogin();
        ScreenshotUtils.capture(driver, "after_login_submit_invalid");

        Assertions.assertTrue(loginPage.getErrorMessage().contains("Email atau password salah"), "Error message should indicate invalid credentials");
    }
}
