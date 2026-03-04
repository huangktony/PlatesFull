import { Request, Response, NextFunction } from 'express';
import { AppError } from '@/utils/errors';
import { logger } from '@/utils/logger';
import { config } from '@/config/env';
import { ResponseUtil } from '@/utils/response';

/**
 * 404 Not Found handler
 * Must be placed before error handler
 */
export function notFoundHandler(req: Request, res: Response): void {
    ResponseUtil.error(
        res,
        `Route not found: ${req.method} ${req.path}`,
        404,
        'NOT_FOUND'
    );
}

/**
 * Global error handler
 * Must be the last middleware in the chain
 */
export function errorHandler(
    err: Error | AppError,
    req: Request,
    res: Response,
    _next: NextFunction
): void {
    // Log error with context
    logger.error('Error occurred', {
        error: err.message,
        stack: err.stack,
        path: req.path,
        method: req.method,
        body: req.body,
        query: req.query,
    });

    // Handle AppError instances
    if (err instanceof AppError) {
        const response = {
            message: err.message,
            code: err.code,
            details: config.nodeEnv === 'development' ? err.details : undefined,
        };

        ResponseUtil.error(res, err.message, err.statusCode, err.code, response.details);
        return;
    }

    // Handle validation errors (e.g., from validators)
    if (err.name === 'ValidationError') {
        ResponseUtil.error(res, err.message, 400, 'VALIDATION_ERROR');
        return;
    }

    // Handle JWT errors
    if (err.name === 'JsonWebTokenError') {
        ResponseUtil.error(res, 'Invalid token', 401, 'INVALID_TOKEN');
        return;
    }

    if (err.name === 'TokenExpiredError') {
        ResponseUtil.error(res, 'Token expired', 401, 'TOKEN_EXPIRED');
        return;
    }

    // Handle unexpected errors
    const message =
        config.nodeEnv === 'development'
            ? err.message
            : 'An unexpected error occurred';

    const details =
        config.nodeEnv === 'development'
            ? {
                message: err.message,
                stack: err.stack,
            }
            : undefined;

    ResponseUtil.error(res, message, 500, 'INTERNAL_ERROR', details);
}
