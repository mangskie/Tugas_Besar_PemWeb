package utils;

import org.apache.commons.io.FileUtils;
import org.openqa.selenium.OutputType;
import org.openqa.selenium.TakesScreenshot;
import org.openqa.selenium.WebDriver;
import config.ConfigReader;

import java.io.File;
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;

public final class ScreenshotUtils {
    private static final DateTimeFormatter FORMATTER = DateTimeFormatter.ofPattern("yyyyMMdd_HHmmss_SSS");

    private ScreenshotUtils() {
        // Utility class
    }

    public static String capture(WebDriver driver, String stepName) {
        try {
            String fileName = String.format("%s_%s.png", stepName.replaceAll("[^a-zA-Z0-9_-]", "_"), LocalDateTime.now().format(FORMATTER));
            Path destinationFolder = Paths.get(ConfigReader.get("screenshotsPath"));
            Files.createDirectories(destinationFolder);
            Path screenshotFile = destinationFolder.resolve(fileName);
            File srcFile = ((TakesScreenshot) driver).getScreenshotAs(OutputType.FILE);
            FileUtils.copyFile(srcFile, screenshotFile.toFile());
            LoggerUtils.info("Saved screenshot: " + screenshotFile.toAbsolutePath());
            return screenshotFile.toAbsolutePath().toString();
        } catch (IOException exception) {
            LoggerUtils.error("Failed to capture screenshot: " + exception.getMessage());
            throw new RuntimeException(exception);
        }
    }
}
