package pages;

import org.openqa.selenium.By;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.PageFactory;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.WebDriverWait;

import java.time.Duration;

public class LoginPage extends BasePage {

    @FindBy(name = "email")
    private WebElement emailField;

    @FindBy(name = "password")
    private WebElement passwordField;

    @FindBy(xpath = "//button[contains(normalize-space(),'Login')]")
    private WebElement loginButton;

    @FindBy(css = ".swal2-html-container")
    private WebElement errorMessage;

    private final By sweetAlertOverlay = By.cssSelector(".swal2-container");

    public LoginPage(WebDriver driver) {
        super(driver);
        PageFactory.initElements(driver, this);
    }

    public void enterEmail(String email) {
        type(emailField, email);
    }

    public void enterUsername(String email) {
        enterEmail(email);
    }

    public void enterPassword(String password) {
        type(passwordField, password);
    }

    public void clickLogin() {
        dismissSweetAlertIfPresent();
        click(loginButton);
    }

    private void dismissSweetAlertIfPresent() {
        try {
            new WebDriverWait(driver, Duration.ofSeconds(2))
                    .until(ExpectedConditions.elementToBeClickable(By.cssSelector(".swal2-confirm")))
                    .click();
            wait.until(ExpectedConditions.invisibilityOfElementLocated(sweetAlertOverlay));
        } catch (Exception ignored) {
            // No SweetAlert present or no confirmation button available
        }
    }

    public String getErrorMessage() {
        return waitUntilVisible(errorMessage).getText().trim();
    }

    public String getEmailValidationMessage() {
        return emailField.getAttribute("validationMessage").trim();
    }

    public String getPasswordValidationMessage() {
        return passwordField.getAttribute("validationMessage").trim();
    }
}
