import { Request, Response, NextFunction } from 'express';
import { AuthRequest } from '@/types';
import { UnauthorizedError } from '@/utils/errors';
import { logger } from '@/utils/logger';
import { AuthService } from '@/services/auth.service';
import { config } from '@/config/env';

/**
 * Require user authentication
 * Validates Supabase JWT token
 */
export async function requireUser(
    req: Request,
    _res: Response,
    next: NextFunction
): Promise<void> {
    try {
        const authHeader = req.headers.authorization;

        if (!authHeader || !authHeader.startsWith('Bearer ')) {
            throw new UnauthorizedError('No token provided');
        }

        const token = authHeader.substring(7);

        // Verify token with Supabase Auth
        const supabaseUser = await AuthService.verifyToken(token);

        const authReq = req as AuthRequest;
        authReq.user = {
            id: supabaseUser.id,
            email: supabaseUser.email!,
        };

        logger.debug('User authenticated', {
            userId: authReq.user.id,
            email: authReq.user.email,
        });
        next();
    }
    catch (error) {
        next(error);
    }
}

/**
 * Require service authentication
 * Use this for service-to-service endpoints
 */
export async function requireServiceAuth(
    req: Request,
    _res: Response,
    next: NextFunction
): Promise<void> {
    try {
        const apiKey = req.headers['x-api-key'];

        if (!apiKey) {
            throw new UnauthorizedError('API key required');
        }

        // Validate API key against service role key
        if (apiKey !== config.supabaseServiceKey) {
            throw new UnauthorizedError('Invalid API key');
        }

        logger.debug('Service authenticated');
        next();
    }
    catch (error) {
        next(error);
    }
}
