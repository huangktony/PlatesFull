/**
 * Auth service for Supabase integration.
 * Your team member will add the Supabase URL and anon key via .env.
 *
 * Usage in Login: auth.login(email, password)
 * Usage in SignUp: auth.signUp(email, password, { fullName, phone, address, ... })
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
      data: metadata, // full_name, phone, address, city, postcode, etc.
    },
  })
  return { data, error }
}

export async function signOut() {
  if (!isSupabaseConfigured()) return { error: null }
  return supabase.auth.signOut()
}
