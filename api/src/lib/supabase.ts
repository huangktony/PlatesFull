import { createClient, SupabaseClient } from '@supabase/supabase-js';
import { config } from '@/config/env';
import { logger } from '@/utils/logger';

/**
 * Supabase client singleton
 * Provides a single instance of the Supabase client for the application
 */
class SupabaseClientSingleton {
    private static instance: SupabaseClient | null = null;

    /**
     * Get Supabase client instance
     * Creates a new instance if one doesn't exist
     */
    static getInstance(): SupabaseClient {
        if (!this.instance) {
            try {
                this.instance = createClient(config.supabaseUrl, config.supabaseServiceKey, {
                    auth: {
                        autoRefreshToken: true,
                        persistSession: false,
                    },
                });

                logger.info('Supabase client initialized');
            }
            catch (error) {
                logger.error('Failed to initialize Supabase client', { error });
                throw error;
            }
        }

        return this.instance;
    }

    /**
     * Create a client with a specific user's JWT
     * Use this for row-level security enforcement
     */
    static getClientWithAuth(jwt: string): SupabaseClient {
        return createClient(config.supabaseUrl, config.supabaseAnonKey, {
            global: {
                headers: {
                    Authorization: `Bearer ${jwt}`,
                },
            },
            auth: {
                autoRefreshToken: false,
                persistSession: false,
            },
        });
    }
}

/**
 * Admin Supabase client (bypasses RLS)
 * Use this for admin operations that need to bypass row-level security
 */
export const supabase = SupabaseClientSingleton.getInstance();

/**
 * Create a user-authenticated Supabase client
 * Use this for operations that respect row-level security
 */
export const getAuthenticatedClient = (jwt: string) =>
    SupabaseClientSingleton.getClientWithAuth(jwt);

/**
 * Database table names
 * Centralized table name constants to prevent typos
 */
export const Tables = {
    USERS: 'users',
    PROFILES: 'profiles',
    // Add more table names as needed
} as const;

/**
 * Test database connection
 */
export async function testDatabaseConnection(): Promise<boolean> {
    try {
        const { error } = await supabase.from(Tables.USERS).select('count').limit(1);

        if (error) {
            logger.error('Database connection test failed', { error });
            return false;
        }

        logger.info('Database connection test successful');
        return true;
    }
    catch (error) {
        logger.error('Database connection test error', { error });
        return false;
    }
}
