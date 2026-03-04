import { Response } from 'express';
import { ApiResponse } from '@/types';

/**
 * Utility class for standardized API responses
 */
export class ResponseUtil {
    /**
     * Send success response
     * @param res - Express Response object
     * @param data - Response data
     * @param statusCode - HTTP status code (default: 200)
     * @param meta - Additional metadata
     */
    static success<T>(
        res: Response,
        data?: T,
        statusCode: number = 200,
        meta?: any
    ): void {
        const response: ApiResponse<T> = {
            success: true,
            data,
        };

        if (meta) {
            response.meta = {
                ...meta,
                timestamp: new Date().toISOString(),
            };
        }

        res.status(statusCode).json(response);
    }

    /**
     * Send error response
     * @param res - Express Response object
     * @param message - Error message
     * @param statusCode - HTTP status code (default: 400)
     * @param code - Error code
     * @param details - Additional error details
     */
    static error(
        res: Response,
        message: string,
        statusCode: number = 400,
        code?: string,
        details?: any
    ): void {
        const response: ApiResponse = {
            success: false,
            error: {
                message,
                code,
                details,
            },
            meta: {
                timestamp: new Date().toISOString(),
            },
        };

        res.status(statusCode).json(response);
    }

    /**
     * Send paginated success response
     * @param res - Express Response object
     * @param data - Response data
     * @param pagination - Pagination metadata
     * @param statusCode - HTTP status code (default: 200)
     */
    static paginated<T>(
        res: Response,
        data: T[],
        pagination: {
            page: number;
            limit: number;
            total: number;
            totalPages: number;
        },
        statusCode: number = 200
    ): void {
        const response: ApiResponse<T[]> = {
            success: true,
            data,
            meta: {
                timestamp: new Date().toISOString(),
                pagination,
            },
        };

        res.status(statusCode).json(response);
    }
}
