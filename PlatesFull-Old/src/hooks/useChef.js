import { useState, useEffect } from "react";
import { CHEFS } from "../data";
import { fetchChefById, getChefImageUrl } from "../lib/chefs";
import { isSupabaseConfigured } from "../lib/supabase";
import { Cuisines } from "../lib/cuisines";
import { City } from "../lib/city";

/**
 * Hook to fetch a single chef by ID with resolved cuisine + city names.
 * Encapsulates loading, error, Supabase fallback, and lookup resolution.
 *
 * @param {string} id - Chef unique ID
 * @returns {{ chef: Object|null, loading: boolean, error: string|null, cuisines: string[], locations: string[], getChefImageUrl: Function }}
 */
export function useChef(id) {
    const [chef, setChef] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [cuisines, setCuisines] = useState([]);
    const [locations, setLocations] = useState([]);

    useEffect(() => {
        let cancelled = false;

        if (!isSupabaseConfigured()) {
            setChef(CHEFS.find((c) => c.id === id) ?? null);
            setLoading(false);
            return;
        }

        setLoading(true);
        setError(null);

        fetchChefById(id)
            .then(async ({ chef: c, error: err }) => {
                if (cancelled) return;
                setChef(c ?? null);
                setError(err?.message ?? null);

                // Resolve cuisine names
                if (c?.cuisines) {
                    try {
                        const allCuisines = await Cuisines.getAll();
                        if (!cancelled) {
                            setCuisines(
                                c.cuisines
                                    .map((cid) =>
                                        allCuisines.find(
                                            (x) =>
                                                x.cuisinesID == parseInt(cid),
                                        ),
                                    )
                                    .filter(Boolean)
                                    .map((x) => x.cuisinesName),
                            );
                        }
                    } catch {
                        /* non-critical */
                    }
                }

                // Resolve city names
                if (c?.cityIds) {
                    try {
                        const allCities = await City.getAll();
                        if (!cancelled) {
                            setLocations(
                                c.cityIds
                                    .map((cid) =>
                                        allCities.find(
                                            (x) => x.cityID == parseInt(cid),
                                        ),
                                    )
                                    .filter(Boolean)
                                    .map((x) => x.cityName),
                            );
                        }
                    } catch {
                        /* non-critical */
                    }
                }
            })
            .finally(() => {
                if (!cancelled) setLoading(false);
            });

        return () => {
            cancelled = true;
        };
    }, [id]);

    return { chef, loading, error, cuisines, locations, getChefImageUrl };
}
