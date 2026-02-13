import { ErrorCode } from '@/types';

/**
 * Base application error class
 */
export class AppError extends Error {
    public readonly statusCode: number;
    public readonly code: ErrorCode;
    public readonly details?: any;
    public readonly isOperational: boolean;

    constructor(
        message: string,
        statusCode: number = 500,
        code: ErrorCode = ErrorCode.INTERNAL_ERROR,
        details?: any
    ) {
        super(message);
        this.statusCode = statusCode;
        this.code = code;
        this.details = details;
        this.isOperational = true;

        Object.setPrototypeOf(this, AppError.prototype);
        Error.captureStackTrace(this, this.constructor);
    }
}

/**
 * 400 Bad Request Error
 */
export class BadRequestError extends AppError {
    constructor(message: string = 'Bad Request', details?: any) {
        super(message, 400, ErrorCode.VALIDATION_ERROR, details);
        Object.setPrototypeOf(this, BadRequestError.prototype);
    }
}

/**
 * 401 Unauthorized Error
 */
export class UnauthorizedError extends AppError {
    constructor(message: string = 'Unauthorized', details?: any) {
        super(message, 401, ErrorCode.UNAUTHORIZED, details);
        Object.setPrototypeOf(this, UnauthorizedError.prototype);
    }
}

/**
 * 403 Forbidden Error
 */
export class ForbiddenError extends AppError {
    constructor(message: string = 'Forbidden', details?: any) {
        super(message, 403, ErrorCode.FORBIDDEN, details);
        Object.setPrototypeOf(this, ForbiddenError.prototype);
    }
}

/**
 * 404 Not Found Error
 */
export class NotFoundError extends AppError {
    constructor(message: string = 'Resource not found', details?: any) {
        super(message, 404, ErrorCode.NOT_FOUND, details);
        Object.setPrototypeOf(this, NotFoundError.prototype);
    }
}

/**
 * 409 Conflict Error
 */
export class ConflictError extends AppError {
    constructor(message: string = 'Resource conflict', details?: any) {
        super(message, 409, ErrorCode.CONFLICT, details);
        Object.setPrototypeOf(this, ConflictError.prototype);
    }
}

/**
 * 429 Too Many Requests Error
 */
export class RateLimitError extends AppError {
    constructor(message: string = 'Too many requests', details?: any) {
        super(message, 429, ErrorCode.RATE_LIMIT_EXCEEDED, details);
        Object.setPrototypeOf(this, RateLimitError.prototype);
    }
}

/**
 * 500 Internal Server Error
 */
export class InternalServerError extends AppError {
    constructor(message: string = 'Internal server error', details?: any) {
        super(message, 500, ErrorCode.INTERNAL_ERROR, details);
        Object.setPrototypeOf(this, InternalServerError.prototype);
    }
}
