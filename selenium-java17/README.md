# Selenium Java 17 Automation

## Project Structure

- `src/main/java` - framework core, page objects, utilities, listeners.
- `src/test/java` - test classes.
- `src/test/resources` - config, test data, logging.
- `test-output` - generated reports, screenshots, videos.

## Requirements

- Java 17
- Maven
- Chrome browser
- Local web application accessible at `http://localhost:8080`

## Run tests

1. Start the application on `http://localhost:8080`.
2. `mvn clean test`
3. Open `test-output/reports/AutomationReport.html`

## Video recording

- Video files are stored in `test-output/videos`
- Recording automatically starts at test start and stops at test end.

## Notes

- Config is read from `src/test/resources/config.properties`
- Excel data is loaded from `src/test/resources/testdata.xlsx`
- Logging is configured in `src/test/resources/log4j2.xml`
