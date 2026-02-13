import { PostgrestError, PostgrestSingleResponse } from '@supabase/supabase-js';
import { logger } from './logger';
import { InternalServerError, NotFoundError } from './errors';

/**
 * Handle Supabase query errors
 * Throws appropriate error based on the Supabase error
 */
export function handleSupabaseError(error: PostgrestError | null, context?: string): never {
    if (!error) {
        throw new InternalServerError('Unknown database error');
    }

    const errorContext = context ? ` (${context})` : '';
    logger.error(`Supabase error${errorContext}`, { error });

    // Handle specific error codes
    switch (error.code) {
    case 'PGRST116':
        throw new NotFoundError('Resource not found');
    case '23505':
        throw new InternalServerError('Duplicate entry');
    case '23503':
        throw new InternalServerError('Foreign key constraint violation');
    default:
        throw new InternalServerError(error.message || 'Database operation failed');
    }
}

/**
 * Unwrap Supabase single response
 * Returns data or throws error
 */
export function unwrapSupabaseSingle<T>(
    response: PostgrestSingleResponse<T>,
    context?: string
): T {
    if (response.error) {
        handleSupabaseError(response.error, context);
    }

    if (!response.data) {
        throw new NotFoundError('Resource not found');
    }

    return response.data;
}

/**
 * Unwrap Supabase response
 * Returns data array or throws error
 */
export function unwrapSupabase<T>(
    response: { data: T[] | null; error: PostgrestError | null },
    context?: string
): T[] {
    if (response.error) {
        handleSupabaseError(response.error, context);
    }

    return response.data || [];
}

/**
 * Safe query wrapper
 * Logs query execution and handles errors gracefully
 */
export async function safeQuery<T>(
    queryFn: () => Promise<T>,
    errorMessage: string = 'Query failed'
): Promise<T> {
    try {
        return await queryFn();
    }
    catch (error) {
        logger.error(errorMessage, { error });
        throw error;
    }
}

/**
 * Build pagination query
 */
export function buildPaginationQuery(
    query: any,
    page: number,
    limit: number
): any {
    const from = (page - 1) * limit;
    const to = from + limit - 1;
    return query.range(from, to);
}

/**
 * Get total count from Supabase response
 */
export function getTotalCount(response: { count: number | null }): number {
    return response.count || 0;
}
