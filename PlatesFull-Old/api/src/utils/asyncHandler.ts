import { Request, Response, NextFunction } from 'express';

type AsyncFunction = (
    req: Request,
    res: Response,
    next: NextFunction
) => Promise<void>;

/**
 * Wraps async route handlers to catch errors and pass them to error middleware
 * @param fn - Async function to wrap
 * @returns Express middleware function
 */
export function asyncHandler(fn: AsyncFunction) {
    return (req: Request, res: Response, next: NextFunction) => {
        Promise.resolve(fn(req, res, next)).catch(next);
    };
}
