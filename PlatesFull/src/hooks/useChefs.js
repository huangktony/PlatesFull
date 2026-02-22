import { useState, useEffect } from "react";
import { CHEFS } from "../data";
import { fetchChefs, getChefImageUrl } from "../lib/chefs";
import { isSupabaseConfigured } from "../lib/supabase";
import { Cuisines } from "../lib/cuisines";

/**
 * Hook to fetch and manage the full chef list with resolved cuisine names.
 * Encapsulates loading, error, Supabase fallback, and batch cuisine resolution.
 *
 * @returns {{ chefs: Array, loading: boolean, error: string|null, cuisineMap: Object, getChefImageUrl: Function }}
 */
export function useChefs() {
    const [chefs, setChefs] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [cuisineMap, setCuisineMap] = useState({});

    useEffect(() => {
        let cancelled = false;

        if (!isSupabaseConfigured()) {
            setChefs(CHEFS);
            setLoading(false);
            return;
        }

        setLoading(true);
        setError(null);

        fetchChefs()
            .then(async ({ chefs: list, error: err }) => {
                if (cancelled) return;
                setError(err?.message ?? null);
                const resolved = err ? [] : list?.length ? list : CHEFS;
                setChefs(resolved);

                // Batch-resolve cuisine names for all chefs in a single getAll() call
                try {
                    const allCuisines = await Cuisines.getAll();
                    if (cancelled) return;
                    const map = {};
                    for (const chef of resolved) {
                        if (chef.cuisines?.length) {
                            map[chef.id] = chef.cuisines
                                .map((id) =>
                                    allCuisines.find(
                                        (c) => c.cuisinesID == parseInt(id),
                                    ),
                                )
                                .filter(Boolean)
                                .map((c) => c.cuisinesName);
                        }
                    }
                    setCuisineMap(map);
                } catch {
                    // Cuisine resolution is non-critical — cards render without tags
                }
            })
            .finally(() => {
                if (!cancelled) setLoading(false);
            });

        return () => {
            cancelled = true;
        };
    }, []);

    return { chefs, loading, error, cuisineMap, getChefImageUrl };
}
