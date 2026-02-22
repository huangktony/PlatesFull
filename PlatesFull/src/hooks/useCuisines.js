import { useState, useEffect } from "react";
import { Cuisines } from "../lib/cuisines";

/**
 * Hook to fetch the full cuisine lookup list from Supabase.
 * Provides a helper to resolve arrays of cuisine IDs to display names.
 *
 * @returns {{ cuisines: Array, loading: boolean, resolveNames: (ids: number[]) => string[] }}
 */
export function useCuisines() {
    const [cuisines, setCuisines] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        Cuisines.getAll()
            .then(setCuisines)
            .catch(() => setCuisines([]))
            .finally(() => setLoading(false));
    }, []);

    /** Resolve an array of cuisine IDs to their display names. */
    const resolveNames = (ids = []) =>
        ids
            .map((id) => cuisines.find((c) => c.cuisinesID == parseInt(id)))
            .filter(Boolean)
            .map((c) => c.cuisinesName);

    return { cuisines, loading, resolveNames };
}
