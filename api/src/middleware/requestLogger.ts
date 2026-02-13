import { Request, Response, NextFunction } from 'express';
import { logger } from '@/utils/logger';

/**
 * Request logging middleware
 * Logs incoming requests with method, path, and response time
 */
export function requestLogger(
    req: Request,
    res: Response,
    next: NextFunction
): void {
    const startTime = Date.now();

    // Log request
    logger.info('Incoming request', {
        method: req.method,
        path: req.path,
        query: req.query,
        ip: req.ip,
        userAgent: req.get('user-agent'),
    });

    // Capture response finish event
    res.on('finish', () => {
        const duration = Date.now() - startTime;

        logger.info('Request completed', {
            method: req.method,
            path: req.path,
            statusCode: res.statusCode,
            duration: `${duration}ms`,
        });
    });

    next();
}
