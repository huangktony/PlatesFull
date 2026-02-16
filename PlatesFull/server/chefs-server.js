/**
 * Server-side chef fetch for dev: runs in Node (Vite middleware) so errors print in the terminal.
 * Uses process.env.VITE_SUPABASE_URL and process.env.VITE_SUPABASE_ANON_KEY.
 */
import { createClient } from '@supabase/supabase-js'

const supabaseUrl = process.env.VITE_SUPABASE_URL
const supabaseAnonKey = process.env.VITE_SUPABASE_ANON_KEY

function get(obj, ...keys) {
  if (!obj) return undefined
  for (const k of keys) {
    if (obj[k] !== undefined && obj[k] !== null) return obj[k]
  }
  return undefined
}

function logError(context, error, details = {}) {
  const msg = error?.message || String(error)
  console.error(`[Chefs API] ${context}: ${msg}`, details)
  return msg
}

async function fetchLookups(supabase) {
  const [postalRes, dishesRes, cityRes] = await Promise.all([
    supabase.from('lkp_postalcode').select('*'),
    supabase.from('lkp_dishes').select('*'),
    supabase.from('lkp_city').select('*'),
  ])

  const errors = []
  if (postalRes.error) {
    errors.push(logError('lkp_postalcode', postalRes.error, { code: postalRes.error.code, details: postalRes.error.details }))
  }
  if (dishesRes.error) {
    errors.push(logError('lkp_dishes', dishesRes.error, { code: dishesRes.error.code, details: dishesRes.error.details }))
  }
  if (cityRes.error) {
    errors.push(logError('lkp_city', cityRes.error, { code: cityRes.error.code, details: cityRes.error.details }))
  }

  const postal = (postalRes.data || []).reduce((acc, row) => {
    const id = get(row, 'id', 'postalcodeid')
    if (id != null) acc[id] = get(row, 'postalcode', 'postal_code', 'postalCode') ?? ''
    return acc
  }, {})

  const dishes = (dishesRes.data || []).reduce((acc, row) => {
    const id = get(row, 'id', 'dishid', 'dishesid')
    if (id != null) acc[id] = get(row, 'cuisinesname', 'cuisinesName', 'cuisine_name') ?? ''
    return acc
  }, {})

  const cities = (cityRes.data || []).reduce((acc, row) => {
    const id = get(row, 'id', 'cityid', 'cityid')
    if (id != null) acc[id] = get(row, 'cityname', 'cityName', 'city_name') ?? ''
    return acc
  }, {})

  return {
    postal,
    dishes,
    cities,
    error: errors.length ? errors.join('; ') : null,
  }
}

function mapChefProfileToChef(row, lookups) {
  const { dishes, cities } = lookups
  const chefId = get(row, 'chefid', 'chefID')
  const uniqueId = get(row, 'chefuniqueid', 'chefUniqueID')
  const id = uniqueId ?? String(chefId)
  const lastName = get(row, 'cheflastname', 'chefLastName') ?? 'Chef'
  const name = lastName
  const profileUrl = get(row, 'profile_url', 'profileUrl')
  const aboutSummary = get(row, 'aboutsummary', 'aboutSummary') ?? ''
  const ratingDesc = get(row, 'rating_desc', 'ratingDesc') ?? ''
  const headline = aboutSummary?.slice(0, 120) || ratingDesc || 'Personal chef'
  const minSpend = get(row, 'chefminimumspend', 'chefMinimumSpend', 'min_spend', 'max_chef_minimum_spend')
  const minPrice = minSpend != null ? Number(minSpend) : null
  const currency = get(row, 'minordercurrency', 'minorderCurrency', 'min_order_currency') ?? '£'
  const ratingCount = get(row, 'rating_count', 'count_rating_points', 'ratingcount')
  const experience = ratingCount != null ? `${ratingCount} reviews` : ''

  const dishIds = get(row, 'chefdishessupported', 'chefDishesSupported') || []
  const cityIds = get(row, 'chefcityserved', 'chefCityServed') || []
  const cuisines = Array.isArray(dishIds)
    ? dishIds.map((idx) => dishes[idx] ?? dishes[String(idx)]).filter(Boolean)
    : []
  const cityNames = Array.isArray(cityIds)
    ? cityIds.map((idx) => cities[idx] ?? cities[String(idx)]).filter(Boolean)
    : []
  const location = cityNames.length ? cityNames.join(', ') : ''

  return {
    id,
    name,
    headline,
    location,
    cuisines: cuisines.length ? cuisines : ['Personal Chef'],
    minPrice: minPrice ?? 0,
    experience,
    bio: aboutSummary,
    image: profileUrl || '',
    gallery: [],
    sampleMenus: [],
    reviews: [],
    currency,
    ratingDesc,
    cityNames,
  }
}

export async function fetchChefsServer() {
  if (!supabaseUrl || !supabaseAnonKey) {
    const msg = 'Supabase is not configured. Set VITE_SUPABASE_URL and VITE_SUPABASE_ANON_KEY in .env'
    console.error('[Chefs API]', msg)
    return { chefs: [], error: { message: msg } }
  }

  const supabase = createClient(supabaseUrl, supabaseAnonKey)

  try {
    const lookupsPromise = fetchLookups(supabase)
    const { data: rows, error } = await supabase.from('chef_profile').select('*')

    if (process.env.NODE_ENV !== 'production') {
      console.debug('[Chefs API] fetchChefs raw Supabase chef_profile:', { rowCount: rows?.length ?? 0, error: error?.message, sample: rows?.[0] })
    }

    if (error) {
      const msg = logError('chef_profile', error, { code: error.code, details: error.details })
      return { chefs: [], error: { message: msg } }
    }

    const lookupsResult = await lookupsPromise
    if (lookupsResult.error) {
      logError('Lookups', new Error(lookupsResult.error))
      return { chefs: [], error: { message: `Lookups: ${lookupsResult.error}` } }
    }

    const chefs = (rows || []).map((row) => mapChefProfileToChef(row, lookupsResult))
    return { chefs, error: null }
  } catch (e) {
    const msg = logError('fetchChefs', e, { stack: e?.stack })
    return { chefs: [], error: { message: msg } }
  }
}

export async function fetchChefByIdServer(id) {
  if (!supabaseUrl || !supabaseAnonKey) {
    const msg = 'Supabase is not configured. Set VITE_SUPABASE_URL and VITE_SUPABASE_ANON_KEY in .env'
    console.error('[Chefs API]', msg)
    return { chef: null, error: { message: msg } }
  }

  const supabase = createClient(supabaseUrl, supabaseAnonKey)

  try {
    const lookupsResult = await fetchLookups(supabase)
    if (lookupsResult.error) {
      logError('Lookups', new Error(lookupsResult.error))
      return { chef: null, error: { message: `Lookups: ${lookupsResult.error}` } }
    }

    const { data: rows, error } = await supabase
      .from('chef_profile')
      .select('*')
      .eq('chefUniqueID', id)
      .limit(1)

    if (process.env.NODE_ENV !== 'production') {
      console.debug('[Chefs API] fetchChefById raw Supabase response:', { id, rowCount: rows?.length ?? 0, error: error?.message, sample: rows?.[0] })
    }

    if (error) {
      const msg = logError('chef_profile (by id)', error, { code: error.code, details: error.details })
      return { chef: null, error: { message: msg } }
    }

    const row = rows?.[0]
    if (!row) return { chef: null, error: null }

    const chef = mapChefProfileToChef(row, lookupsResult)
    return { chef, error: null }
  } catch (e) {
    const msg = logError('fetchChefById', e, { stack: e?.stack })
    return { chef: null, error: { message: msg } }
  }
}
