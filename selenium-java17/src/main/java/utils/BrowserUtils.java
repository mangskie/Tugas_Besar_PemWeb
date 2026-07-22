package utils;

import org.openqa.selenium.JavascriptExecutor;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.ElementClickInterceptedException;

public final class BrowserUtils {
    private BrowserUtils() {
        // Utility class
    }

    public static void click(WebDriver driver, WebElement element, String stepName) {
        LoggerUtils.info("Clicking element for step: " + stepName);
        ScreenshotUtils.capture(driver, stepName + "_before_click");
        try {
            element.click();
        } catch (ElementClickInterceptedException e) {
            LoggerUtils.warn("Click intercepted for step: " + stepName + ". Falling back to JavaScript click.");
            if (driver instanceof JavascriptExecutor jsExecutor) {
                jsExecutor.executeScript("arguments[0].click();", element);
            } else {
                throw e;
            }
        }
        LoggerUtils.info("Clicked element for step: " + stepName);
    }

    public static void sendKeys(WebDriver driver, WebElement element, String data, String stepName) {
        LoggerUtils.info("Typing into element for step: " + stepName);
        ScreenshotUtils.capture(driver, stepName + "_before_type");
        element.clear();
        element.sendKeys(data);
        ScreenshotUtils.capture(driver, stepName + "_after_type");
    }

    public static void scrollToElement(WebDriver driver, WebElement element) {
        if (driver instanceof JavascriptExecutor jsExecutor) {
            jsExecutor.executeScript("arguments[0].scrollIntoView(true);", element);
        }
    }

    public static String getPageTitle(WebDriver driver) {
        return driver.getTitle();
    }
}
