package utils;

import constants.Constants;
import org.apache.poi.ss.usermodel.Cell;
import org.apache.poi.ss.usermodel.DataFormatter;
import org.apache.poi.ss.usermodel.Row;
import org.apache.poi.ss.usermodel.Sheet;
import org.apache.poi.ss.usermodel.Workbook;
import org.apache.poi.xssf.usermodel.XSSFWorkbook;

import java.io.BufferedReader;
import java.io.FileInputStream;
import java.io.FileReader;
import java.io.IOException;
import java.io.InputStreamReader;
import java.nio.charset.StandardCharsets;
import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;

public final class ExcelUtils {
    private ExcelUtils() {
        // Utility class
    }

    public static List<Map<String, String>> readTestData(String sheetName) {
        String testDataPath = Constants.TEST_DATA_PATH;
        if (testDataPath.toLowerCase().endsWith(".csv")) {
            return readCsvTestData(testDataPath);
        }

        List<Map<String, String>> sheetData = new ArrayList<>();
        try (FileInputStream fis = new FileInputStream(testDataPath);
             Workbook workbook = new XSSFWorkbook(fis)) {
            Sheet sheet = workbook.getSheet(sheetName);
            if (sheet == null) {
                throw new IllegalArgumentException("Sheet not found: " + sheetName);
            }
            DataFormatter formatter = new DataFormatter();
            Row headerRow = sheet.getRow(0);
            if (headerRow == null) {
                throw new IllegalStateException("Header row is missing in test data sheet: " + sheetName);
            }
            List<String> headers = new ArrayList<>();
            for (Cell headerCell : headerRow) {
                headers.add(formatter.formatCellValue(headerCell));
            }
            for (int rowIndex = 1; rowIndex <= sheet.getLastRowNum(); rowIndex++) {
                Row row = sheet.getRow(rowIndex);
                if (row == null) {
                    continue;
                }
                Map<String, String> rowData = new HashMap<>();
                for (int colIndex = 0; colIndex < headers.size(); colIndex++) {
                    Cell cell = row.getCell(colIndex);
                    String value = cell != null ? formatter.formatCellValue(cell) : "";
                    rowData.put(headers.get(colIndex), value);
                }
                sheetData.add(rowData);
            }
        } catch (IOException e) {
            throw new RuntimeException("Failed to read Excel test data: " + e.getMessage(), e);
        }
        return sheetData;
    }

    private static List<Map<String, String>> readCsvTestData(String testDataPath) {
        List<Map<String, String>> sheetData = new ArrayList<>();
        try (BufferedReader reader = new BufferedReader(
                new InputStreamReader(new FileInputStream(testDataPath), StandardCharsets.UTF_8))) {
            String headerLine = reader.readLine();
            if (headerLine == null) {
                throw new IllegalStateException("Header row is missing in CSV test data: " + testDataPath);
            }
            String[] headers = headerLine.split(",", -1);
            String line;
            while ((line = reader.readLine()) != null) {
                if (line.trim().isEmpty()) {
                    continue;
                }
                String[] values = line.split(",", -1);
                Map<String, String> rowData = new HashMap<>();
                for (int i = 0; i < headers.length; i++) {
                    String key = headers[i].trim();
                    String value = i < values.length ? values[i].trim() : "";
                    rowData.put(key, value);
                }
                sheetData.add(rowData);
            }
        } catch (IOException e) {
            throw new RuntimeException("Failed to read CSV test data: " + e.getMessage(), e);
        }
        return sheetData;
    }
}
