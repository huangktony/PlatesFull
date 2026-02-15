/**
 * Auth service for Supabase integration.
 * Your team member will add the Supabase URL and anon key via .env.
 *
 * Usage in Login: auth.login(email, password)
 * Usage in SignUp: auth.signUp(email, password, metadata) then auth.upsertProfile(userId, profileData)
 */

import { supabase, isSupabaseConfigured } from './supabase'

export async function login(email, password) {
  if (!isSupabaseConfigured()) {
    return { error: { message: 'Supabase is not configured yet. Add VITE_SUPABASE_URL and VITE_SUPABASE_ANON_KEY to .env' } }
  }

  const { data, error } = await supabase.auth.signInWithPassword({ email, password })
  return { data, error }
}

export async function signUp(email, password, metadata = {}) {
  if (!isSupabaseConfigured()) {
    return { error: { message: 'Supabase is not configured yet. Add VITE_SUPABASE_URL and VITE_SUPABASE_ANON_KEY to .env' } }
  }

  const { data, error } = await supabase.auth.signUp({
    email,
    password,
    options: {
      data: metadata,
    },
  })
  return { data, error }
}

/**
 * Upsert sign-up profile into public.profiles. Call after successful signUp.
 * Requires profiles table and RLS (see docs/SUPABASE_PROFILES_TABLE.sql).
 */
export async function upsertProfile(userId, profile) {
  if (!isSupabaseConfigured()) {
    return { error: { message: 'Supabase is not configured' } }
  }

  const { error } = await supabase.from('profiles').upsert(
    {
      id: userId,
      email: profile.email,
      first_name: profile.first_name,
      last_name: profile.last_name,
      phone_country_code: profile.phone_country_code ?? '+1',
      phone_number: profile.phone_number || null,
      address_line_1: profile.address_line_1 || null,
      address_line_2: profile.address_line_2 || null,
      city: profile.city || null,
      postal_code: profile.postal_code || null,
      state: profile.state || null,
      country: profile.country || 'United States Of America',
      accepted_terms_at: profile.accepted_terms_at || null,
      updated_at: new Date().toISOString(),
    },
    { onConflict: 'id' }
  )
  return { error }
}

export async function signOut() {
  if (!isSupabaseConfigured()) return { error: null }
  return supabase.auth.signOut()
}
