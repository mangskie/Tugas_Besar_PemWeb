package utils;

import config.ConfigReader;
import org.monte.media.math.Rational;
import org.monte.screenrecorder.ScreenRecorder;

import java.awt.*;
import java.io.File;
import java.io.IOException;
import java.text.SimpleDateFormat;
import java.util.Date;

import static org.monte.media.FormatKeys.*;
import static org.monte.media.VideoFormatKeys.*;

public final class VideoRecorderUtils {
    private static ScreenRecorder screenRecorder;

    private VideoRecorderUtils() {
        // Utility class
    }

    public static void startRecording(String testName) {
        try {
            String videoFolder = ConfigReader.get("videosPath");
            File directory = new File(videoFolder);
            if (!directory.exists()) {
                directory.mkdirs();
            }
            Dimension screenSize = Toolkit.getDefaultToolkit().getScreenSize();
            int width = screenSize.width;
            int height = screenSize.height;

            Rectangle captureArea = new Rectangle(0, 0, width, height);
            GraphicsConfiguration gc = GraphicsEnvironment.getLocalGraphicsEnvironment().getDefaultScreenDevice().getDefaultConfiguration();
            String videoName = testName.replaceAll("[^a-zA-Z0-9_-]", "_") + "_" + new SimpleDateFormat("yyyyMMdd_HHmmss").format(new Date());

            screenRecorder = new ScreenRecorder(gc, captureArea,
                    new org.monte.media.Format(MediaTypeKey, MediaType.FILE, MimeTypeKey, MIME_AVI),
                    new org.monte.media.Format(MediaTypeKey, MediaType.VIDEO, EncodingKey, ENCODING_AVI_TECHSMITH_SCREEN_CAPTURE,
                            CompressorNameKey, ENCODING_AVI_TECHSMITH_SCREEN_CAPTURE,
                            DepthKey, 24, FrameRateKey, Rational.valueOf(15), QualityKey, 1.0f,
                            KeyFrameIntervalKey, 15 * 60),
                    new org.monte.media.Format(MediaTypeKey, MediaType.VIDEO, EncodingKey, "black",
                            FrameRateKey, Rational.valueOf(30)),
                    null,
                    new File(videoFolder));

            screenRecorder.start();
            LoggerUtils.info("Video recording started for test: " + testName);
        } catch (IOException | AWTException exception) {
            LoggerUtils.error("Unable to start video recording: " + exception.getMessage());
            throw new RuntimeException(exception);
        }
    }

    public static void stopRecording() {
        try {
            if (screenRecorder != null) {
                screenRecorder.stop();
                LoggerUtils.info("Video recording stopped");
                screenRecorder = null;
            }
        } catch (IOException exception) {
            LoggerUtils.error("Unable to stop video recording: " + exception.getMessage());
            throw new RuntimeException(exception);
        }
    }
}
