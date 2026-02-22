/**
 * Chefs data from Supabase: chef_profile + lookups (lkp_postalcode, lkp_dishes, lkp_city).
 * Maps DB shape to the UI shape used by OurChefs and ChefProfile.
 */
import { supabase, isSupabaseConfigured } from "./supabase";

const supabaseUrl = import.meta.env.VITE_SUPABASE_URL;
const storageBucket = import.meta.env.VITE_SUPABASE_STORAGE_BUCKET || "avatars";

/**
 * Resolve profile_url to a full image URL. If it's already http(s), return as-is.
 * Otherwise treat as Supabase Storage path and return the public URL.
 */
export function getChefImageUrl(profileUrl) {
    if (!profileUrl) return "";
    if (profileUrl.startsWith("http://") || profileUrl.startsWith("https://"))
        return profileUrl;
    if (!supabaseUrl) return profileUrl;
    const path = String(profileUrl).replace(/^\//, "");
    return `${supabaseUrl}/storage/v1/object/public/${storageBucket}/${path}`;
}

// Normalize key (Supabase may return snake_case or camelCase)
function get(obj, ...keys) {
    if (!obj) return undefined;
    for (const k of keys) {
        if (obj[k] !== undefined && obj[k] !== null) return obj[k];
    }
    return undefined;
}

/** Build a single error string and log to console for debugging */
function reportError(context, error, details = {}) {
    const msg = error?.message || String(error);
    const out = `[Chefs] ${context}: ${msg}`;
    console.error(out, details);
    return msg;
}

/**
 * Fetch lookup tables for resolving IDs to names.
 * Returns { lookups, error } — if error is set, lookups may be partial.
 */
async function fetchLookups() {
    const [postalRes, dishesRes, cityRes] = await Promise.all([
        supabase.from("lkp_postalcode").select("*"),
        supabase.from("lkp_dishes").select("*"),
        supabase.from("lkp_city").select("*"),
    ]);

    const errors = [];
    if (postalRes.error) {
        const m = reportError("lkp_postalcode", postalRes.error, {
            code: postalRes.error.code,
            details: postalRes.error.details,
        });
        errors.push(`lkp_postalcode: ${m}`);
    }
    if (dishesRes.error) {
        const m = reportError("lkp_dishes", dishesRes.error, {
            code: dishesRes.error.code,
            details: dishesRes.error.details,
        });
        errors.push(`lkp_dishes: ${m}`);
    }
    if (cityRes.error) {
        const m = reportError("lkp_city", cityRes.error, {
            code: cityRes.error.code,
            details: cityRes.error.details,
        });
        errors.push(`lkp_city: ${m}`);
    }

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
        const id = get(row, "id", "cityid", "cityid");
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
 * Map a chef_profile row + lookups to the UI chef shape.
 */
function mapChefProfileToChef(row, lookups) {
    const { dishes, cities } = lookups;
    const chefId = get(row, "chefid", "chefID");
    const uniqueId = get(row, "chefuniqueid", "chefUniqueID");
    const id = uniqueId ?? String(chefId);
    const lastName = get(row, "cheflastname", "chefLastName") ?? "Chef";
    const name = lastName;
    const profileUrl = get(row, "profile_url", "profileUrl");
    const aboutSummary = get(row, "aboutsummary", "aboutSummary") ?? "";
    const ratingDesc = get(row, "rating_desc", "ratingDesc") ?? "";
    const headline =
        aboutSummary?.slice(0, 120) || ratingDesc || "Personal chef";
    const minSpend = get(row, "max(chefMinimumSpend)");
    console.log("Minimum Spend", minSpend);
    const minPrice = minSpend != null ? Number(minSpend) : null;
    const currency =
        get(
            row,
            "minordercurrency",
            "minorderCurrency",
            "min_order_currency",
        ) ?? "£";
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

    const cuisines = dishIds;
    //   ? dishIds.map((idx) => dishes[idx] ?? dishes[String(idx)]).filter(Boolean)
    //   : []
    const cityNames = Array.isArray(cityIds)
        ? cityIds
              .map((idx) => cities[idx] ?? cities[String(idx)])
              .filter(Boolean)
        : [];
    const location = cityNames.length ? cityNames.join(", ") : "";

    console.log("Ooga booga");
    return {
        id,
        name,
        headline,
        location,
        cuisines: cuisines,
        minPrice: minPrice ?? 0,
        experience,
        bio: aboutSummary,
        image: profileUrl || "",
        gallery: [],
        sampleMenus: [],
        reviews: [],
        // Raw for profile page
        currency,
        ratingDesc,
        cityNames,
        cityIds,
    };
}

/**
 * Fetch all chefs from chef_profile and resolve lookups.
 * In dev, uses /api/chefs so errors are logged in the terminal (Vite server).
 */
export async function fetchChefs() {
    if (!isSupabaseConfigured()) {
        return { chefs: [], error: { message: "Supabase is not configured." } };
    }

    // In dev, proxy through Vite server so errors print in the terminal
    if (import.meta.env.DEV) {
        try {
            const res = await fetch("/api/chefs");
            const data = await res.json();
            if (!res.ok) {
                return {
                    chefs: [],
                    error: { message: data?.error?.message || res.statusText },
                };
            }
            return {
                chefs: data.chefs ?? [],
                error: data.error ? { message: data.error.message } : null,
            };
        } catch (e) {
            return {
                chefs: [],
                error: { message: e?.message || "Failed to fetch /api/chefs" },
            };
        }
    }

    try {
        const lookupsPromise = fetchLookups();
        const { data: rows, error } = await supabase
            .from("chef_profile")
            .select("*");

        if (error) {
            const msg = reportError("chef_profile", error, {
                code: error.code,
                details: error.details,
            });
            return { chefs: [], error: { message: msg } };
        }

        const lookupsResult = await lookupsPromise;
        const lookups = lookupsResult.error
            ? {
                  postal: lookupsResult.postal,
                  dishes: lookupsResult.dishes,
                  cities: lookupsResult.cities,
              }
            : lookupsResult;
        if (lookupsResult.error) {
            reportError("Lookups", new Error(lookupsResult.error));
            return {
                chefs: [],
                error: { message: `Lookups: ${lookupsResult.error}` },
            };
        }

        const chefs = (rows || []).map((row) =>
            mapChefProfileToChef(row, lookups),
        );
        return { chefs, error: null };
    } catch (e) {
        const msg = e?.message || String(e);
        reportError("fetchChefs", e, { stack: e?.stack });
        return { chefs: [], error: { message: msg } };
    }
}

/**
 * Fetch a single chef by id (chefUniqueID or chefID).
 * In dev, uses /api/chefs/:id so the request runs on the server (avoids "secret API key in browser" error).
 */
export async function fetchChefById(id) {
    if (!isSupabaseConfigured()) {
        return {
            chef: null,
            error: { message: "Supabase is not configured." },
        };
    }

    if (import.meta.env.DEV) {
        try {
            const res = await fetch(`/api/chefs/${encodeURIComponent(id)}`);
            const data = await res.json();
            if (!res.ok) {
                return {
                    chef: null,
                    error: { message: data?.error?.message || res.statusText },
                };
            }
            return {
                chef: data.chef ?? null,
                error: data.error ? { message: data.error.message } : null,
            };
        } catch (e) {
            return {
                chef: null,
                error: { message: e?.message || "Failed to fetch chef" },
            };
        }
    }

    try {
        const lookupsResult = await fetchLookups();
        if (lookupsResult.error) {
            reportError(
                "fetchChefById lookups",
                new Error(lookupsResult.error),
            );
            return {
                chef: null,
                error: { message: `Lookups: ${lookupsResult.error}` },
            };
        }
        const lookups = lookupsResult;

        const { data: rows, error } = await supabase
            .from("chef_profile")
            .select("*")
            .eq("chefUniqueID", id)
            .limit(1);

        if (import.meta.env.DEV) {
            console.debug("[Chefs] fetchChefById raw Supabase response:", {
                id,
                rowCount: rows?.length ?? 0,
                error: error?.message,
                sample: rows?.[0],
            });
        }

        if (error) {
            const msg = reportError("chef_profile (by id)", error, {
                code: error.code,
                details: error.details,
            });
            return { chef: null, error: { message: msg } };
        }

        const row = rows?.[0];
        if (!row) {
            return { chef: null, error: null };
        }

        const chef = mapChefProfileToChef(row, lookups);
        return { chef, error: null };
    } catch (e) {
        const msg = e?.message || String(e);
        reportError("fetchChefById", e, { stack: e?.stack });
        return { chef: null, error: { message: msg } };
    }
}
