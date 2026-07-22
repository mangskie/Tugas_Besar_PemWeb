package utils;

import org.junit.jupiter.api.extension.ExtensionContext;
import org.junit.jupiter.api.extension.TestExecutionExceptionHandler;

import java.util.concurrent.atomic.AtomicInteger;

public class RetryAnalyzer implements TestExecutionExceptionHandler {
    private static final int MAX_RETRY = 1;
    private final ThreadLocal<AtomicInteger> retryCount = ThreadLocal.withInitial(AtomicInteger::new);

    @Override
    public void handleTestExecutionException(ExtensionContext context, Throwable throwable) throws Throwable {
        int currentRetry = retryCount.get().getAndIncrement();
        if (currentRetry < MAX_RETRY) {
            LoggerUtils.warn("Retrying test " + context.getDisplayName() + " attempt " + (currentRetry + 1));
            throw new RetryableTestException(throwable);
        }
        retryCount.remove();
        throw throwable;
    }

    public static class RetryableTestException extends RuntimeException {
        public RetryableTestException(Throwable cause) {
            super(cause);
        }
    }
}
