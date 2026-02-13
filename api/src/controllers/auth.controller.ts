import { Request, Response } from 'express';
import { AuthRequest } from '@/types';
import { ResponseUtil } from '@/utils/response';
import { AuthService } from '@/services/auth.service';
import { UserService } from '@/services/user.service';
import { BadRequestError } from '@/utils/errors';
import { logger } from '@/utils/logger';

/**
 * Authentication controller
 * Handles authentication endpoints
 */
export class AuthController {
    /**
     * Sign up new user
     * POST /api/v1/auth/signup
     */
    static async signUp(req: Request, res: Response): Promise<void> {
        const { email, password, firstName, lastName } = req.body;

        if (!email || !password) {
            throw new BadRequestError('Email and password are required');
        }

        logger.info('Sign up request', { email });

        // Create auth user
        const { user, session } = await AuthService.signUp(email, password, {
            first_name: firstName,
            last_name: lastName,
        });

        // Create user profile
        await UserService.createUser({
            id: user.id,
            email: user.email!,
            firstName,
            lastName,
            role: 'user',
            createdAt: new Date(user.created_at),
            updatedAt: new Date(user.created_at),
        });

        ResponseUtil.success(
            res,
            {
                user: {
                    id: user.id,
                    email: user.email,
                },
                session: {
                    access_token: session.access_token,
                    refresh_token: session.refresh_token,
                    expires_at: session.expires_at,
                },
            },
            201
        );
    }

    /**
     * Sign in user
     * POST /api/v1/auth/signin
     */
    static async signIn(req: Request, res: Response): Promise<void> {
        const { email, password } = req.body;

        if (!email || !password) {
            throw new BadRequestError('Email and password are required');
        }

        logger.info('Sign in request', { email });

        const { user, session } = await AuthService.signIn(email, password);

        ResponseUtil.success(res, {
            user: {
                id: user.id,
                email: user.email,
            },
            session: {
                access_token: session.access_token,
                refresh_token: session.refresh_token,
                expires_at: session.expires_at,
            },
        });
    }

    /**
     * Sign out user
     * POST /api/v1/auth/signout
     */
    static async signOut(req: Request, res: Response): Promise<void> {
        const authReq = req as AuthRequest;
        const token = req.headers.authorization?.substring(7);

        if (!token) {
            throw new BadRequestError('No token provided');
        }

        logger.info('Sign out request', { userId: authReq.user?.id });

        await AuthService.signOut(token);

        ResponseUtil.success(res, { message: 'Signed out successfully' });
    }

    /**
     * Refresh access token
     * POST /api/v1/auth/refresh
     */
    static async refreshToken(req: Request, res: Response): Promise<void> {
        const { refresh_token } = req.body;

        if (!refresh_token) {
            throw new BadRequestError('Refresh token is required');
        }

        logger.info('Token refresh request');

        const { user, session } = await AuthService.refreshToken(refresh_token);

        ResponseUtil.success(res, {
            user: {
                id: user.id,
                email: user.email,
            },
            session: {
                access_token: session.access_token,
                refresh_token: session.refresh_token,
                expires_at: session.expires_at,
            },
        });
    }

    /**
     * Request password reset
     * POST /api/v1/auth/password-reset
     */
    static async requestPasswordReset(req: Request, res: Response): Promise<void> {
        const { email } = req.body;

        if (!email) {
            throw new BadRequestError('Email is required');
        }

        logger.info('Password reset request', { email });

        await AuthService.requestPasswordReset(email);

        ResponseUtil.success(res, {
            message: 'Password reset email sent',
        });
    }

    /**
     * Update password
     * POST /api/v1/auth/password-update
     */
    static async updatePassword(req: Request, res: Response): Promise<void> {
        const { newPassword } = req.body;
        const token = req.headers.authorization?.substring(7);

        if (!newPassword) {
            throw new BadRequestError('New password is required');
        }

        if (!token) {
            throw new BadRequestError('No token provided');
        }

        logger.info('Password update request');

        await AuthService.updatePassword(token, newPassword);

        ResponseUtil.success(res, {
            message: 'Password updated successfully',
        });
    }

    /**
     * Get current user
     * GET /api/v1/auth/me
     */
    static async getCurrentUser(req: Request, res: Response): Promise<void> {
        const authReq = req as AuthRequest;

        if (!authReq.user) {
            throw new BadRequestError('User not authenticated');
        }

        logger.info('Get current user', { userId: authReq.user.id });

        const userProfile = await UserService.findUserById(authReq.user.id);

        ResponseUtil.success(res, {
            id: authReq.user.id,
            email: authReq.user.email,
            role: authReq.user.role,
            firstName: userProfile?.firstName,
            lastName: userProfile?.lastName,
        });
    }
}
