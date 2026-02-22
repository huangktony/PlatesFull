import { supabase } from "./supabase";

/**
 * Maps the frontend form results to the database schema for lkp_booking table.
 * @param {Object} formData - The results object from the quote form.
 * @param {string} [userId] - Optional user ID if the user is authenticated.
 * @returns {Object} The payload ready for Supabase insertion.
 */
export const mapBookingToSchema = (formData, userId = null) => {
    return {
        event_type: formData.eventType,
        occasion: formData.occasion,
        location: formData.location,
        experience_type: formData.experienceType,
        guest_count: formData.guestCount,
        meal_timing: formData.mealTiming,
        cuisine_preferences: formData.cuisinePreferences,
        event_date:
            formData.eventDate instanceof Date
                ? formData.eventDate.toISOString()
                : formData.eventDate,
        dietary_restrictions: formData.dietaryRestrictions,
        package_type: formData.packageType,
        additional_details: formData.additionalDetails,
        user_id: userId,
    };
};

/**
 * Inserts a new booking quote into the lkp_booking table.
 * @param {Object} formData - The results object from the quote form.
 * @param {string} [userId] - Optional user ID.
 * @returns {Promise<{data: any, error: any}>} The result of the insert operation.
 */
export const createBooking = async (formData, userId = null) => {
    if (!supabase) {
        console.error("Supabase client is not initialized");
        return { data: null, error: new Error("Supabase not configured") };
    }

    const payload = mapBookingToSchema(formData, userId);

    const { data, error } = await supabase
        .from("lkp_booking")
        .insert([payload])
        .select()
        .single();

    console.log("Booking creation response:", { data, error });
    return { data, error };
};
