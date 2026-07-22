package pages;

import org.openqa.selenium.WebDriver;
import org.openqa.selenium.WebElement;
import org.openqa.selenium.support.FindBy;
import org.openqa.selenium.support.PageFactory;

public class DashboardPage extends BasePage {

    @FindBy(xpath = "//a[contains(normalize-space(),'Tambah Karyawan')]")
    private WebElement addEmployeeButton;

    @FindBy(xpath = "//table[contains(@class, 'table')]")
    private WebElement employeeTable;

    public DashboardPage(WebDriver driver) {
        super(driver);
        PageFactory.initElements(driver, this);
    }

    public String getEmployeePageActionText() {
        return getText(addEmployeeButton);
    }

    public boolean isEmployeePageLoaded() {
        return waitUntilVisible(employeeTable).isDisplayed();
    }
}
