import { Request, Response } from 'express';
import { AuthRequest } from '@/types';
import { ResponseUtil } from '@/utils/response';
import { UserService } from '@/services/user.service';
import { BadRequestError, NotFoundError } from '@/utils/errors';
import { logger } from '@/utils/logger';

/**
 * User controller
 * Handles user-related endpoints
 */
export class UserController {
    /**
     * Get all users (paginated)
     * GET /api/v1/users
     */
    static async getAll(req: Request, res: Response): Promise<void> {
        const page = parseInt(req.query.page as string) || 1;
        const limit = parseInt(req.query.limit as string) || 10;

        logger.info('Fetching users', { page, limit });

        const result = await UserService.getAllUsers(page, limit);

        ResponseUtil.paginated(res, result.users, {
            page,
            limit,
            total: result.total,
            totalPages: Math.ceil(result.total / limit),
        });
    }

    /**
     * Get user by ID
     * GET /api/v1/users/:id
     */
    static async getById(req: Request, res: Response): Promise<void> {
        const { id } = req.params;

        if (!id) {
            throw new BadRequestError('User ID is required');
        }

        logger.info('Fetching user by ID', { id });

        const user = await UserService.findUserById(id);

        if (!user) {
            throw new NotFoundError('User not found');
        }

        ResponseUtil.success(res, user);
    }

    /**
     * Get current authenticated user
     * GET /api/v1/users/me
     */
    static async getMe(req: Request, res: Response): Promise<void> {
        const authReq = req as AuthRequest;

        if (!authReq.user) {
            throw new BadRequestError('User not authenticated');
        }

        logger.info('Fetching current user', { userId: authReq.user.id });

        const user = await UserService.findUserById(authReq.user.id);

        if (!user) {
            throw new NotFoundError('User not found');
        }

        ResponseUtil.success(res, user);
    }

    /**
     * Create new user
     * POST /api/v1/users
     */
    static async create(req: Request, res: Response): Promise<void> {
        const userData = req.body;

        logger.info('Creating new user', { email: userData.email });

        const user = await UserService.createUser(userData);

        ResponseUtil.success(res, user, 201);
    }

    /**
     * Update user
     * PUT /api/v1/users/:id
     */
    static async update(req: Request, res: Response): Promise<void> {
        const { id } = req.params;
        const userData = req.body;

        if (!id) {
            throw new BadRequestError('User ID is required');
        }

        logger.info('Updating user', { id });

        const user = await UserService.updateUser(id, userData);

        ResponseUtil.success(res, user);
    }

    /**
     * Delete user
     * DELETE /api/v1/users/:id
     */
    static async delete(req: Request, res: Response): Promise<void> {
        const { id } = req.params;

        if (!id) {
            throw new BadRequestError('User ID is required');
        }

        logger.info('Deleting user', { id });

        await UserService.deleteUser(id);

        ResponseUtil.success(res, { message: 'User deleted successfully' });
    }
}
