import { User } from '@/types';
import { logger } from '@/utils/logger';
import { NotFoundError, ConflictError } from '@/utils/errors';
import { supabase, Tables } from '@/lib/supabase';
import {
    unwrapSupabase,
    unwrapSupabaseSingle,
    buildPaginationQuery,
} from '@/utils/supabase-helpers';

/**
 * User service
 * Business logic for user operations using Supabase
 */
export class UserService {
    /**
     * Get all users with pagination
     * @param page - Page number
     * @param limit - Items per page
     */
    static async getAllUsers(
        page: number,
        limit: number
    ): Promise<{ users: User[]; total: number }> {
        try {
            logger.info('Fetching all users', { page, limit });

            // Get total count
            const { count } = await supabase
                .from(Tables.USERS)
                .select('*', { count: 'exact', head: true });

            // Get paginated users
            const query = supabase
                .from(Tables.USERS)
                .select('*')
                .order('created_at', { ascending: false });

            const response = await buildPaginationQuery(query, page, limit);
            const users = unwrapSupabase<User>(response, 'getAllUsers');

            return {
                users,
                total: count || 0,
            };
        }
        catch (error) {
            logger.error('Error fetching users', { error, page, limit });
            throw error;
        }
    }

    /**
     * Find user by ID
     * @param id - User ID
     */
    static async findUserById(id: string): Promise<User | null> {
        try {
            logger.info('Finding user by ID', { id });

            const response = await supabase
                .from(Tables.USERS)
                .select('*')
                .eq('id', id)
                .single();

            if (response.error) {
                if (response.error.code === 'PGRST116') {
                    return null;
                }
                throw response.error;
            }

            return response.data as User;
        }
        catch (error) {
            logger.error('Error finding user', { error, id });
            throw error;
        }
    }

    /**
     * Find user by email
     * @param email - User email
     */
    static async findUserByEmail(email: string): Promise<User | null> {
        try {
            logger.info('Finding user by email', { email });

            const response = await supabase
                .from(Tables.USERS)
                .select('*')
                .eq('email', email)
                .single();

            if (response.error) {
                if (response.error.code === 'PGRST116') {
                    return null;
                }
                throw response.error;
            }

            return response.data as User;
        }
        catch (error) {
            logger.error('Error finding user by email', { error, email });
            throw error;
        }
    }

    /**
     * Create new user profile
     * Note: Auth users are created via AuthService.signUp
     * This creates the associated profile record
     * @param userData - User data
     */
    static async createUser(userData: Partial<User>): Promise<User> {
        try {
            logger.info('Creating user profile', { email: userData.email });

            // Check if user already exists
            if (userData.email) {
                const existingUser = await this.findUserByEmail(userData.email);
                if (existingUser) {
                    throw new ConflictError('User with this email already exists');
                }
            }

            const response = await supabase
                .from(Tables.USERS)
                .insert([
                    {
                        email: userData.email,
                        role: userData.role || 'user',
                        first_name: userData.firstName,
                        last_name: userData.lastName,
                    },
                ])
                .select()
                .single();

            const user = unwrapSupabaseSingle<User>(response, 'createUser');

            logger.info('User profile created successfully', { userId: user.id });
            return user;
        }
        catch (error) {
            logger.error('Error creating user', { error, userData });
            throw error;
        }
    }

    /**
     * Update user
     * @param id - User ID
     * @param userData - Updated user data
     */
    static async updateUser(id: string, userData: Partial<User>): Promise<User> {
        try {
            logger.info('Updating user', { id });

            // Check if user exists
            const existingUser = await this.findUserById(id);
            if (!existingUser) {
                throw new NotFoundError('User not found');
            }

            const response = await supabase
                .from(Tables.USERS)
                .update({
                    role: userData.role,
                    first_name: userData.firstName,
                    last_name: userData.lastName,
                    updated_at: new Date().toISOString(),
                })
                .eq('id', id)
                .select()
                .single();

            const updatedUser = unwrapSupabaseSingle<User>(response, 'updateUser');

            logger.info('User updated successfully', { userId: id });
            return updatedUser;
        }
        catch (error) {
            logger.error('Error updating user', { error, id, userData });
            throw error;
        }
    }

    /**
     * Delete user
     * Note: This only deletes the profile. Auth user should be deleted separately
     * @param id - User ID
     */
    static async deleteUser(id: string): Promise<void> {
        try {
            logger.info('Deleting user', { id });

            // Check if user exists
            const existingUser = await this.findUserById(id);
            if (!existingUser) {
                throw new NotFoundError('User not found');
            }

            const response = await supabase.from(Tables.USERS).delete().eq('id', id);

            if (response.error) {
                throw response.error;
            }

            logger.info('User deleted successfully', { userId: id });
        }
        catch (error) {
            logger.error('Error deleting user', { error, id });
            throw error;
        }
    }
}
