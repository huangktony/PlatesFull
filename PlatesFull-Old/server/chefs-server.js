/**
 * Server-side chef fetch: runs in Node (Vite middleware).
 * Uses process.env for Supabase credentials.
 * Shared mapping logic lives in src/lib/chef-mapper.js.
 */
import { createClient } from "@supabase/supabase-js";
import {
  logError,
  fetchLookupsWithClient,
  mapChefProfileToChef,
} from "../src/lib/chef-mapper.js";

const supabaseUrl = process.env.VITE_SUPABASE_URL;
const supabaseAnonKey = process.env.VITE_SUPABASE_ANON_KEY;

const NOT_CONFIGURED_MSG =
  "Supabase is not configured. Set VITE_SUPABASE_URL and VITE_SUPABASE_ANON_KEY in .env";

function getClient() {
  if (!supabaseUrl || !supabaseAnonKey) return null;
  return createClient(supabaseUrl, supabaseAnonKey);
}

export async function fetchChefsServer() {
  const supabase = getClient();
  if (!supabase) return { chefs: [], error: { message: NOT_CONFIGURED_MSG } };

  try {
    const [lookupsResult, { data: rows, error }] = await Promise.all([
      fetchLookupsWithClient(supabase),
      supabase.from("chef_profile").select("*"),
    ]);

    if (error) {
      const msg = logError("chef_profile", error, { code: error.code });
      return { chefs: [], error: { message: msg } };
    }
    if (lookupsResult.error) {
      return {
        chefs: [],
        error: { message: `Lookups: ${lookupsResult.error}` },
      };
    }

    const chefs = (rows || []).map((row) =>
      mapChefProfileToChef(row, lookupsResult),
    );
    return { chefs, error: null };
  } catch (e) {
    const msg = logError("fetchChefs", e, { stack: e?.stack });
    return { chefs: [], error: { message: msg } };
  }
}

export async function fetchChefByIdServer(id) {
  const supabase = getClient();
  if (!supabase) return { chef: null, error: { message: NOT_CONFIGURED_MSG } };

  try {
    const lookupsResult = await fetchLookupsWithClient(supabase);
    if (lookupsResult.error) {
      return {
        chef: null,
        error: { message: `Lookups: ${lookupsResult.error}` },
      };
    }

    const { data: rows, error } = await supabase
      .from("chef_profile")
      .select("*")
      .eq("chefUniqueID", id)
      .limit(1);

    if (error) {
      const msg = logError("chef_profile (by id)", error, {
        code: error.code,
      });
      return { chef: null, error: { message: msg } };
    }

    const row = rows?.[0];
    if (!row) return { chef: null, error: null };

    return { chef: mapChefProfileToChef(row, lookupsResult), error: null };
  } catch (e) {
    const msg = logError("fetchChefById", e, { stack: e?.stack });
    return { chef: null, error: { message: msg } };
  }
}
