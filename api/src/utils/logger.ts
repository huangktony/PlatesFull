import { config } from '@/config/env';

type LogLevel = 'info' | 'warn' | 'error' | 'debug';

/**
 * Custom logger class with formatted output
 */
class Logger {
    private isDevelopment = config.nodeEnv === 'development';

    private formatMessage(level: LogLevel, message: string, context?: any): string {
        const timestamp = new Date().toISOString();
        const contextStr = context ? ` ${JSON.stringify(context)}` : '';
        return `[${timestamp}] [${level.toUpperCase()}] ${message}${contextStr}`;
    }

    private shouldLog(level: LogLevel): boolean {
        const levels: LogLevel[] = ['error', 'warn', 'info', 'debug'];
        const configLevel = config.logLevel as LogLevel;
        return levels.indexOf(level) <= levels.indexOf(configLevel);
    }

    /**
     * Log info message
     */
    public info(message: string, context?: any): void {
        if (this.shouldLog('info')) {
            console.log(this.formatMessage('info', message, context));
        }
    }

    /**
     * Log warning message
     */
    public warn(message: string, context?: any): void {
        if (this.shouldLog('warn')) {
            console.warn(this.formatMessage('warn', message, context));
        }
    }

    /**
     * Log error message
     */
    public error(message: string, context?: any): void {
        if (this.shouldLog('error')) {
            console.error(this.formatMessage('error', message, context));
        }
    }

    /**
     * Log debug message (development only)
     */
    public debug(message: string, context?: any): void {
        if (this.isDevelopment && this.shouldLog('debug')) {
            console.debug(this.formatMessage('debug', message, context));
        }
    }
}

export const logger = new Logger();
