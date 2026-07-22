package reports;

import com.aventstack.extentreports.ExtentReports;
import com.aventstack.extentreports.reporter.ExtentSparkReporter;
import config.ConfigReader;

import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;

public final class ExtentManager {
    private static ExtentReports extentReports;

    private ExtentManager() {
        // Utility class
    }

    public static synchronized ExtentReports createInstance() {
        if (extentReports == null) {
            Path reportFolder = Paths.get(ConfigReader.get("reportsPath"));
            try {
                Files.createDirectories(reportFolder);
            } catch (Exception ignored) {
            }
            String reportPath = reportFolder.resolve("AutomationReport.html").toAbsolutePath().toString();
            ExtentSparkReporter sparkReporter = new ExtentSparkReporter(reportPath);
            sparkReporter.config().setDocumentTitle("Automation Execution Report");
            sparkReporter.config().setReportName("Selenium Java 17 Regression");
            sparkReporter.config().setTimelineEnabled(true);

            extentReports = new ExtentReports();
            extentReports.attachReporter(sparkReporter);
            extentReports.setSystemInfo("Application", ConfigReader.get("baseUrl"));
            extentReports.setSystemInfo("Browser", ConfigReader.get("browser"));
            extentReports.setSystemInfo("Environment", "QA");
            extentReports.setSystemInfo("Java Version", System.getProperty("java.version"));
        }
        return extentReports;
    }

    public static synchronized void flushReports() {
        if (extentReports != null) {
            extentReports.flush();
        }
    }
}
