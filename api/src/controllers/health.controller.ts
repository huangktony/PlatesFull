import { Request, Response } from 'express';
import { ResponseUtil } from '@/utils/response';
import { logger } from '@/utils/logger';
import { testDatabaseConnection } from '@/lib/supabase';

/**
 * Health check controller
 * Handles health check endpoints
 */
export class HealthController {
    /**
     * Basic health check
     * GET /api/v1/health
     */
    static async check(_req: Request, res: Response): Promise<void> {
        logger.debug('Health check requested');

        ResponseUtil.success(res, {
            status: 'ok',
            timestamp: new Date().toISOString(),
            uptime: process.uptime(),
            environment: process.env.NODE_ENV,
        });
    }

    /**
     * Detailed health check
     * GET /api/v1/health/detailed
     */
    static async detailedCheck(_req: Request, res: Response): Promise<void> {
        logger.debug('Detailed health check requested');

        // Test database connection
        const dbConnected = await testDatabaseConnection();

        const health = {
            status: dbConnected ? 'ok' : 'degraded',
            timestamp: new Date().toISOString(),
            uptime: process.uptime(),
            environment: process.env.NODE_ENV,
            memory: {
                used: Math.round(process.memoryUsage().heapUsed / 1024 / 1024),
                total: Math.round(process.memoryUsage().heapTotal / 1024 / 1024),
                unit: 'MB',
            },
            services: {
                database: dbConnected ? 'ok' : 'error',
                supabase: dbConnected ? 'ok' : 'error',
            },
        };

        ResponseUtil.success(res, health);
    }
}
