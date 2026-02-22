import { useState, useEffect } from "react";
import { City } from "../lib/city";

/**
 * Hook to fetch the full city lookup list from Supabase.
 * Provides a helper to resolve arrays of city IDs to display names.
 *
 * @returns {{ cities: Array, loading: boolean, resolveNames: (ids: number[]) => string[] }}
 */
export function useCities() {
    const [cities, setCities] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        City.getAll()
            .then(setCities)
            .catch(() => setCities([]))
            .finally(() => setLoading(false));
    }, []);

    /** Resolve an array of city IDs to their display names. */
    const resolveNames = (ids = []) =>
        ids
            .map((id) => cities.find((c) => c.cityID == parseInt(id)))
            .filter(Boolean)
            .map((c) => c.cityName);

    return { cities, loading, resolveNames };
}
