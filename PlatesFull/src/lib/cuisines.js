import { supabase } from "../lib/supabase";

export const Cuisines = {
    tableName: "lkp_dishes",
    _cache: null,

    async getAll() {
        if (this._cache) return this._cache;

        const { data, error } = await supabase
            .from(this.tableName)
            .select("*")
            .order("cuisinesName", { ascending: true });

        if (error) {
            console.error("Error fetching cuisines:", error);
            return [];
        }

        this._cache = data;
        return data;
    },

    async getById(id) {
        // Try to find in cache first
        if (this._cache) {
            return this._cache.find((c) => c.cuisinesID === id) || null;
        }

        const { data, error } = await supabase
            .from(this.tableName)
            .select("*")
            .eq("cuisinesID", id)
            .single();

        if (error) {
            console.error(`Error fetching cuisine with ID ${id}:`, error);
            return null;
        }
        return data;
    },

    async getName(id) {
        const cuisines = await this.getAll();
        const cuisine = cuisines.find((c) => c.cuisinesID === id);
        return cuisine ? cuisine.cuisinesName : null;
    },

    async getId(name) {
        const cuisines = await this.getAll();
        const cuisine = cuisines.find(
            (c) => c.cuisinesName.toLowerCase() === name.toLowerCase(),
        );
        return cuisine ? cuisine.cuisinesID : null;
    },

    async getActive() {
        const { data, error } = await supabase
            .from(this.tableName)
            .select("*")
            .eq("cuisinesStatus", 1)
            .order("cuisinesName", { ascending: true });

        if (error) {
            console.error("Error fetching active cuisines:", error);
            return [];
        }
        return data;
    },
};
