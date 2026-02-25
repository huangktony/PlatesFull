import { supabase, isSupabaseConfigured } from './supabase'

export async function getProfile(userId) {
  if (!isSupabaseConfigured()) {
    return { data: null, error: { message: 'Supabase is not configured.' } }
  }

  const { data, error } = await supabase
    .from('profiles')
    .select('*')
    .eq('id', userId)
    .single()

  return { data, error }
}

export async function updateProfile(userId, updates) {
  if (!isSupabaseConfigured()) {
    return { data: null, error: { message: 'Supabase is not configured.' } }
  }

  const { data, error } = await supabase
    .from('profiles')
    .update(updates)
    .eq('id', userId)
    .select()
    .single()

  return { data, error }
}