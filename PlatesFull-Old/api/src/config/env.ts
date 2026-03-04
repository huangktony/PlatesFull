import dotenv from 'dotenv';
import path from 'path';

// Load environment-specific .env files
const nodeEnv = process.env.NODE_ENV || 'development';

// Load .env files in order of precedence
dotenv.config({ path: path.resolve(process.cwd(), `.env.${nodeEnv}.local`) });
dotenv.config({ path: path.resolve(process.cwd(), `.env.${nodeEnv}`) });
dotenv.config({ path: path.resolve(process.cwd(), '.env') });

export interface EnvConfig {
    nodeEnv: string;
    port: number;
    corsOrigin: string;
    jwtSecret: string;
    jwtExpiresIn: string;
    logLevel: string;
    supabaseUrl: string;
    supabaseAnonKey: string;
    supabaseServiceKey: string;
}

// Validate required environment variables
const requiredEnvVars = [
    'NODE_ENV',
    'PORT',
    'CORS_ORIGIN',
    'JWT_SECRET',
    'SUPABASE_URL',
    'SUPABASE_ANON_KEY',
    'SUPABASE_SERVICE_KEY',
];

const missingEnvVars = requiredEnvVars.filter((envVar) => !process.env[envVar]);

if (missingEnvVars.length > 0) {
    throw new Error(
        `Missing required environment variables: ${missingEnvVars.join(', ')}`
    );
}

// Export structured config object
export const config: EnvConfig = {
    nodeEnv: process.env.NODE_ENV!,
    port: parseInt(process.env.PORT!, 10),
    corsOrigin: process.env.CORS_ORIGIN!,
    jwtSecret: process.env.JWT_SECRET!,
    jwtExpiresIn: process.env.JWT_EXPIRES_IN || '7d',
    logLevel: process.env.LOG_LEVEL || 'info',
    supabaseUrl: process.env.SUPABASE_URL!,
    supabaseAnonKey: process.env.SUPABASE_ANON_KEY!,
    supabaseServiceKey: process.env.SUPABASE_SERVICE_KEY!,
};

// Validate port is a valid number
if (isNaN(config.port)) {
    throw new Error('PORT must be a valid number');
}
