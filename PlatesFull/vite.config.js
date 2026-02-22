import { defineConfig, loadEnv } from "vite";
import react from "@vitejs/plugin-react";
import tailwindcss from "@tailwindcss/vite";

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
    // Load .env so server/chefs-server.js sees VITE_SUPABASE_* in process.env (terminal logs)
    const env = loadEnv(mode, process.cwd(), "");
    Object.assign(process.env, env);

    return {
        plugins: [
            react(),
            tailwindcss(),
            {
                name: "chefs-api",
                configureServer(server) {
                    server.middlewares.use(async (req, res, next) => {
                        const isList =
                            req.url === "/api/chefs" && req.method === "GET";
                        const singleMatch =
                            req.method === "GET" &&
                            req.url?.startsWith("/api/chefs/");
                        const chefId = singleMatch
                            ? decodeURIComponent(
                                  req.url
                                      .slice("/api/chefs/".length)
                                      .split("?")[0],
                              )
                            : null;

                        if (isList) {
                            try {
                                const { fetchChefsServer } =
                                    await import("./server/chefs-server.js");
                                const result = await fetchChefsServer();
                                if (result.error)
                                    console.error(
                                        "[Chefs API] Response error:",
                                        result.error.message,
                                    );
                                res.setHeader(
                                    "Content-Type",
                                    "application/json",
                                );
                                res.end(JSON.stringify(result));
                            } catch (e) {
                                console.error("[Chefs API]", e);
                                res.statusCode = 500;
                                res.setHeader(
                                    "Content-Type",
                                    "application/json",
                                );
                                res.end(
                                    JSON.stringify({
                                        chefs: [],
                                        error: {
                                            message: e?.message || String(e),
                                        },
                                    }),
                                );
                            }
                            return;
                        }

                        if (chefId) {
                            try {
                                const { fetchChefByIdServer } =
                                    await import("./server/chefs-server.js");
                                const result =
                                    await fetchChefByIdServer(chefId);
                                if (result.error)
                                    console.error(
                                        "[Chefs API] Response error:",
                                        result.error.message,
                                    );
                                res.setHeader(
                                    "Content-Type",
                                    "application/json",
                                );
                                res.end(JSON.stringify(result));
                            } catch (e) {
                                console.error("[Chefs API]", e);
                                res.statusCode = 500;
                                res.setHeader(
                                    "Content-Type",
                                    "application/json",
                                );
                                res.end(
                                    JSON.stringify({
                                        chef: null,
                                        error: {
                                            message: e?.message || String(e),
                                        },
                                    }),
                                );
                            }
                            return;
                        }

                        next();
                    });
                },
            },
        ],
    };
});
