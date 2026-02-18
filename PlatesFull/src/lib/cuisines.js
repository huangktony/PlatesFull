import { supabase } from "@/lib/supabase";

export const CuisineEnum = {
    BBQ: 1,
    American: 2,
    Brazilian: 3,
    British: 4,
    Brunch: 5,
    Caribbean: 6,
    Chinese: 7,
    Christmas: 8,
    "Fine Dining": 9,
    French: 10,
    Fusion: 11,
    Greek: 12,
    Indian: 13,
    Italian: 14,
    Japanese: 15,
    Korean: 16,
    Malaysian: 17,
    "Meal Prep": 18,
    Mediterranean: 19,
    Mexican: 20,
    "Middle Eastern": 21,
    "Modern European": 22,
    "Pan Asian": 23,
    Peruvian: 24,
    Polish: 25,
    Portuguese: 26,
    Scottish: 27,
    Spanish: 28,
    "Sri Lankan": 29,
    Thai: 30,
    Turkish: 31,
    indian: 32,
    Indian: 33,
    French: 34,
    French: 35,
    BBQ: 36,
    European: 37,
    Spanish: 38,
    Brazilian: 39,
    Mediterranean: 40,
    Moroccan: 41,
    Dessert: 42,
    Fusion: 43,
    American: 44,
    Mixologists: 45,
    Baking: 46,
    "Food Truck": 47,
    African: 48,
    Other: 49,
    Asian: 50,
};

export const Cuisines = {
    tableName: "lkp_dishes",

    async getAll() {
        const { data, error } = await supabase
            .from(this.tableName)
            .select("*")
            .order("cuisinesName", { ascending: true });

        if (error) {
            console.error("Error fetching cuisines:", error);
            return [];
        }
        return data;
    },

    async getById(id) {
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
