import { supabase } from "./supabase";

export const City = {
    tableName: "lkp_city",
    _cache: null,

    async getAll() {
        if (this._cache) return this._cache;

        const { data, error } = await supabase
            .from(this.tableName)
            .select("*")
            .order("cityName", { ascending: true });

        if (error) {
            console.error("Error fetching cities:", error);
            return [];
        }

        this._cache = data;
        return data;
    },

    async getById(id) {
        // Try to find in cache first
        if (this._cache) {
            return this._cache.find((c) => c.cityID === id) || null;
        }

        const { data, error } = await supabase
            .from(this.tableName)
            .select("*")
            .eq("cityID", id)
            .single();

        if (error) {
            console.error(`Error fetching city with ID ${id}:`, error);
            return null;
        }
        return data;
    },

    async getName(id) {
        const cities = await this.getAll();
        const city = cities.find((c) => c.cityID === id);
        return city ? city.cityName : null;
    },

    async getId(name) {
        const cities = await this.getAll();
        const city = cities.find(
            (c) => c.cityName.toLowerCase() === name.toLowerCase(),
        );
        return city ? city.cityID : null;
    },
};
