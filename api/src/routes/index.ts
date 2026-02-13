import { Router } from 'express';
import v1Routes from './v1';

const router = Router();

// Mount v1 routes
router.use('/v1', v1Routes);

// Root endpoint
router.get('/', (_req, res) => {
    res.json({
        success: true,
        message: 'PlatesFull API',
        version: '1.0.0',
        endpoints: {
            health: '/api/v1/health',
            users: '/api/v1/users',
        },
    });
});

export default router;
