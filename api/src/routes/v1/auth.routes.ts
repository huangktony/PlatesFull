import { Router } from 'express';
import { AuthController } from '@/controllers/auth.controller';
import { requireUser } from '@/middleware';
import { asyncHandler } from '@/utils/asyncHandler';

const router = Router();

/**
 * POST /api/v1/auth/signup
 * Register a new user
 */
router.post('/signup', asyncHandler(AuthController.signUp));

/**
 * POST /api/v1/auth/signin
 * Sign in with email and password
 */
router.post('/signin', asyncHandler(AuthController.signIn));

/**
 * POST /api/v1/auth/signout
 * Sign out current user
 */
router.post('/signout', requireUser, asyncHandler(AuthController.signOut));

/**
 * POST /api/v1/auth/refresh
 * Refresh access token
 */
router.post('/refresh', asyncHandler(AuthController.refreshToken));

/**
 * POST /api/v1/auth/password-reset
 * Request password reset email
 */
router.post('/password-reset', asyncHandler(AuthController.requestPasswordReset));

/**
 * POST /api/v1/auth/password-update
 * Update user password
 */
router.post('/password-update', requireUser, asyncHandler(AuthController.updatePassword));

/**
 * GET /api/v1/auth/me
 * Get current authenticated user
 */
router.get('/me', requireUser, asyncHandler(AuthController.getCurrentUser));

export default router;
