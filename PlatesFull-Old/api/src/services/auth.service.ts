import { supabase } from '@/lib/supabase';
import { logger } from '@/utils/logger';
import { UnauthorizedError, BadRequestError } from '@/utils/errors';
import { User } from '@supabase/supabase-js';

/**
 * Authentication service
 * Handles user authentication with Supabase
 */
export class AuthService {
    /**
     * Sign up a new user
     * @param email - User email
     * @param password - User password
     * @param metadata - Additional user metadata
     */
    static async signUp(
        email: string,
        password: string,
        metadata?: Record<string, any>
    ): Promise<{ user: User; session: any }> {
        try {
            logger.info('Signing up new user', { email });

            const { data, error } = await supabase.auth.signUp({
                email,
                password,
                options: {
                    data: metadata,
                },
            });

            if (error) {
                logger.error('Sign up failed', { error, email });
                throw new BadRequestError(error.message);
            }

            if (!data.user || !data.session) {
                throw new BadRequestError('Sign up failed');
            }

            logger.info('User signed up successfully', { userId: data.user.id });
            return { user: data.user, session: data.session };
        }
        catch (error) {
            logger.error('Error during sign up', { error, email });
            throw error;
        }
    }

    /**
     * Sign in with email and password
     * @param email - User email
     * @param password - User password
     */
    static async signIn(
        email: string,
        password: string
    ): Promise<{ user: User; session: any }> {
        try {
            logger.info('Signing in user', { email });

            const { data, error } = await supabase.auth.signInWithPassword({
                email,
                password,
            });

            if (error) {
                logger.error('Sign in failed', { error, email });
                throw new UnauthorizedError('Invalid credentials');
            }

            if (!data.user || !data.session) {
                throw new UnauthorizedError('Invalid credentials');
            }

            logger.info('User signed in successfully', { userId: data.user.id });
            return { user: data.user, session: data.session };
        }
        catch (error) {
            logger.error('Error during sign in', { error, email });
            throw error;
        }
    }

    /**
     * Sign out user
     * @param accessToken - User's access token
     */
    static async signOut(accessToken: string): Promise<void> {
        try {
            logger.info('Signing out user');

            const { error } = await supabase.auth.admin.signOut(accessToken);

            if (error) {
                logger.error('Sign out failed', { error });
                throw new BadRequestError(error.message);
            }

            logger.info('User signed out successfully');
        }
        catch (error) {
            logger.error('Error during sign out', { error });
            throw error;
        }
    }

    /**
     * Verify JWT token
     * @param token - JWT token to verify
     */
    static async verifyToken(token: string): Promise<User> {
        try {
            const { data, error } = await supabase.auth.getUser(token);

            if (error || !data.user) {
                logger.warn('Token verification failed', { error });
                throw new UnauthorizedError('Invalid or expired token');
            }

            logger.debug('Token verified', { userId: data.user.id });
            return data.user;
        }
        catch (error) {
            logger.error('Error verifying token', { error });
            throw error;
        }
    }

    /**
     * Refresh access token
     * @param refreshToken - Refresh token
     */
    static async refreshToken(refreshToken: string): Promise<{ user: User; session: any }> {
        try {
            logger.info('Refreshing token');

            const { data, error } = await supabase.auth.refreshSession({
                refresh_token: refreshToken,
            });

            if (error || !data.user || !data.session) {
                logger.error('Token refresh failed', { error });
                throw new UnauthorizedError('Invalid refresh token');
            }

            logger.info('Token refreshed successfully', { userId: data.user.id });
            return { user: data.user, session: data.session };
        }
        catch (error) {
            logger.error('Error refreshing token', { error });
            throw error;
        }
    }

    /**
     * Request password reset
     * @param email - User email
     */
    static async requestPasswordReset(email: string): Promise<void> {
        try {
            logger.info('Password reset requested', { email });

            const { error } = await supabase.auth.resetPasswordForEmail(email);

            if (error) {
                logger.error('Password reset request failed', { error, email });
                throw new BadRequestError(error.message);
            }

            logger.info('Password reset email sent', { email });
        }
        catch (error) {
            logger.error('Error requesting password reset', { error, email });
            throw error;
        }
    }

    /**
     * Update user password
     * @param accessToken - User's access token
     * @param newPassword - New password
     */
    static async updatePassword(accessToken: string, newPassword: string): Promise<void> {
        try {
            logger.info('Updating user password');

            // First verify the token
            const user = await this.verifyToken(accessToken);

            const { error } = await supabase.auth.admin.updateUserById(user.id, {
                password: newPassword,
            });

            if (error) {
                logger.error('Password update failed', { error });
                throw new BadRequestError(error.message);
            }

            logger.info('Password updated successfully', { userId: user.id });
        }
        catch (error) {
            logger.error('Error updating password', { error });
            throw error;
        }
    }

    /**
     * Get user by ID (admin only)
     * @param userId - User ID
     */
    static async getUserById(userId: string): Promise<User> {
        try {
            logger.info('Fetching user by ID', { userId });

            const { data, error } = await supabase.auth.admin.getUserById(userId);

            if (error || !data.user) {
                logger.error('Failed to fetch user', { error, userId });
                throw new UnauthorizedError('User not found');
            }

            return data.user;
        }
        catch (error) {
            logger.error('Error fetching user', { error, userId });
            throw error;
        }
    }
}
