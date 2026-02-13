import { Router } from 'express';
import { HealthController } from '@/controllers/health.controller';
import { asyncHandler } from '@/utils/asyncHandler';

const router = Router();

/**
 * GET /api/v1/health
 * Basic health check endpoint
 */
router.get('/', asyncHandler(HealthController.check));

/**
 * GET /api/v1/health/detailed
 * Detailed health check with service statuses
 */
router.get('/detailed', asyncHandler(HealthController.detailedCheck));

export default router;
