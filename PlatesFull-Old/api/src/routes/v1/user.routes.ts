import { Router } from 'express';
import { UserController } from '@/controllers/user.controller';
import { requireUser } from '@/middleware';
import { asyncHandler } from '@/utils/asyncHandler';

const router = Router();

/**
 * GET /api/v1/users/me
 * Get current authenticated user
 */
router.get('/me', requireUser, asyncHandler(UserController.getMe));

/**
 * GET /api/v1/users
 * Get all users
 */
router.get('/', requireUser, asyncHandler(UserController.getAll));

/**
 * GET /api/v1/users/:id
 * Get user by ID
 */
router.get('/:id', requireUser, asyncHandler(UserController.getById));

/**
 * POST /api/v1/users
 * Create new user
 */
router.post('/', requireUser, asyncHandler(UserController.create));

/**
 * PUT /api/v1/users/:id
 * Update user
 */
router.put('/:id', requireUser, asyncHandler(UserController.update));

/**
 * DELETE /api/v1/users/:id
 * Delete user
 */
router.delete('/:id', requireUser, asyncHandler(UserController.delete));

export default router;
