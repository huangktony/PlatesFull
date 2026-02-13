import { createApp } from './app';
import { config } from './config/env';
import { logger } from './utils/logger';

const PORT = config.port;

const app = createApp();

const server = app.listen(PORT, () => {
    logger.info(`Server running on port ${PORT}`, {
        environment: config.nodeEnv,
        port: PORT,
    });
});

// Graceful shutdown handler
const gracefulShutdown = (signal: string) => {
    logger.info(`${signal} received, starting graceful shutdown`);

    server.close(() => {
        logger.info('HTTP server closed');
        process.exit(0);
    });

    // Force shutdown after 10 seconds
    setTimeout(() => {
        logger.error('Forced shutdown after timeout');
        process.exit(1);
    }, 10000);
};

// Handle shutdown signals
process.on('SIGTERM', () => gracefulShutdown('SIGTERM'));
process.on('SIGINT', () => gracefulShutdown('SIGINT'));

// Handle unhandled rejections
process.on('unhandledRejection', (reason: Error) => {
    logger.error('Unhandled Rejection', { error: reason });
    throw reason;
});

// Handle uncaught exceptions
process.on('uncaughtException', (error: Error) => {
    logger.error('Uncaught Exception', { error });
    process.exit(1);
});
