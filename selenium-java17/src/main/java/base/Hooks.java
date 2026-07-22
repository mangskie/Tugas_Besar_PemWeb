package base;

import com.aventstack.extentreports.ExtentReports;
import org.junit.jupiter.api.extension.AfterAllCallback;
import org.junit.jupiter.api.extension.BeforeAllCallback;
import org.junit.jupiter.api.extension.ExtensionContext;
import reports.ExtentManager;
import utils.LoggerUtils;

public class Hooks implements BeforeAllCallback, AfterAllCallback {
    @Override
    public void beforeAll(ExtensionContext context) {
        ExtentManager.createInstance();
        LoggerUtils.info("ExtentReports instance initialized");
    }

    @Override
    public void afterAll(ExtensionContext context) {
        ExtentManager.flushReports();
        LoggerUtils.info("ExtentReports flushed and reports generated");
    }
}
