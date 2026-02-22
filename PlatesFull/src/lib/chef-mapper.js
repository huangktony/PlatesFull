/**
 * Pure data-mapping utilities shared between client (browser) and server (Node).
 * No environment-specific imports — safe to use in any context.
 */

/** Case-insensitive key lookup that handles snake_case / camelCase DB columns. */
export function get(obj, ...keys) {
    if (!obj) return undefined;
    for (const k of keys) {
        if (obj[k] !== undefined && obj[k] !== null) return obj[k];
    }
    return undefined;
}

/** Log a structured error and return its message string. */
export function logError(context, error, details = {}) {
    const msg = error?.message || String(error);
    console.error(`[Chefs] ${context}: ${msg}`, details);
    return msg;
}

/**
 * Fetch lookup tables (postal codes, dishes/cuisines, cities) using the
 * provided Supabase client. Works in both Node and browser contexts.
 */
export async function fetchLookupsWithClient(supabase) {
    const [postalRes, dishesRes, cityRes] = await Promise.all([
        supabase.from("lkp_postalcode").select("*"),
        supabase.from("lkp_dishes").select("*"),
        supabase.from("lkp_city").select("*"),
    ]);

    const errors = [];
    if (postalRes.error)
        errors.push(
            logError("lkp_postalcode", postalRes.error, {
                code: postalRes.error.code,
            }),
        );
    if (dishesRes.error)
        errors.push(
            logError("lkp_dishes", dishesRes.error, {
                code: dishesRes.error.code,
            }),
        );
    if (cityRes.error)
        errors.push(
            logError("lkp_city", cityRes.error, { code: cityRes.error.code }),
        );

    const postal = (postalRes.data || []).reduce((acc, row) => {
        const id = get(row, "id", "postalcodeid");
        if (id != null)
            acc[id] = get(row, "postalcode", "postal_code", "postalCode") ?? "";
        return acc;
    }, {});

    const dishes = (dishesRes.data || []).reduce((acc, row) => {
        const id = get(row, "id", "dishid", "dishesid");
        if (id != null)
            acc[id] =
                get(row, "cuisinesname", "cuisinesName", "cuisine_name") ?? "";
        return acc;
    }, {});

    const cities = (cityRes.data || []).reduce((acc, row) => {
        const id = get(row, "id", "cityid");
        if (id != null)
            acc[id] = get(row, "cityname", "cityName", "city_name") ?? "";
        return acc;
    }, {});

    return {
        postal,
        dishes,
        cities,
        error: errors.length ? errors.join("; ") : null,
    };
}

/**
 * Map a single chef_profile row + lookups into the UI-friendly chef shape.
 */
export function mapChefProfileToChef(row, lookups) {
    const { cities } = lookups;
    const chefId = get(row, "chefid", "chefID");
    const uniqueId = get(row, "chefuniqueid", "chefUniqueID");
    const id = uniqueId ?? String(chefId);
    const name = get(row, "cheflastname", "chefLastName") ?? "Chef";
    const profileUrl = get(row, "profile_url", "profileUrl");
    const aboutSummary = get(row, "aboutsummary", "aboutSummary") ?? "";
    const ratingDesc = get(row, "rating_desc", "ratingDesc") ?? "";
    const headline =
        aboutSummary?.slice(0, 120) || ratingDesc || "Personal chef";
    const minSpend = get(row, "max(chefMinimumSpend)");
    const minPrice = minSpend != null ? Number(minSpend) : null;
    const currency =
        get(
            row,
            "minordercurrency",
            "minorderCurrency",
            "min_order_currency",
        ) ?? "$";
    const ratingCount = get(
        row,
        "rating_count",
        "count_rating_points",
        "ratingcount",
    );
    const experience = ratingCount != null ? `${ratingCount} reviews` : "";

    const dishIds =
        get(row, "chefdishessupported", "chefDishesSupported") || [];
    const cityIds = get(row, "chefcityserved", "chefCityServed") || [];

    const cityNames = Array.isArray(cityIds)
        ? cityIds
              .map((idx) => cities[idx] ?? cities[String(idx)])
              .filter(Boolean)
        : [];

    return {
        id,
        name,
        headline,
        location: cityNames.join(", "),
        cuisines: dishIds,
        minPrice: minPrice ?? 0,
        experience,
        bio: aboutSummary,
        image: profileUrl || "",
        gallery: [],
        sampleMenus: [],
        reviews: [],
        currency,
        ratingDesc,
        cityNames,
        cityIds,
    };
}
