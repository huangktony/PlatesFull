-- =============================================================================
-- ONE-TIME BACKFILL: copy profile data from auth.users into public.profiles
-- Run this ONCE in Supabase Dashboard → SQL Editor after you have existing users
-- whose profiles are empty or missing.
-- =============================================================================

insert into public.profiles (
  id,
  email,
  first_name,
  last_name,
  phone_country_code,
  phone_number,
  address_line_1,
  address_line_2,
  city,
  postal_code,
  state,
  country,
  accepted_terms_at,
  updated_at
)
select
  u.id,
  u.email,
  coalesce(u.raw_user_meta_data->>'first_name', ''),
  coalesce(u.raw_user_meta_data->>'last_name', ''),
  coalesce(u.raw_user_meta_data->>'phone_country_code', '+1'),
  nullif(trim(u.raw_user_meta_data->>'phone_number'), ''),
  nullif(trim(u.raw_user_meta_data->>'address_line_1'), ''),
  nullif(trim(u.raw_user_meta_data->>'address_line_2'), ''),
  nullif(trim(u.raw_user_meta_data->>'city'), ''),
  nullif(trim(u.raw_user_meta_data->>'postal_code'), ''),
  nullif(trim(u.raw_user_meta_data->>'state'), ''),
  coalesce(nullif(trim(u.raw_user_meta_data->>'country'), ''), 'United States Of America'),
  case
    when u.raw_user_meta_data->>'accepted_terms_at' is not null
         and u.raw_user_meta_data->>'accepted_terms_at' <> ''
    then (u.raw_user_meta_data->>'accepted_terms_at')::timestamptz
    else null
  end,
  now()
from auth.users u
on conflict (id) do update set
  email = excluded.email,
  first_name = excluded.first_name,
  last_name = excluded.last_name,
  phone_country_code = excluded.phone_country_code,
  phone_number = excluded.phone_number,
  address_line_1 = excluded.address_line_1,
  address_line_2 = excluded.address_line_2,
  city = excluded.city,
  postal_code = excluded.postal_code,
  state = excluded.state,
  country = excluded.country,
  accepted_terms_at = excluded.accepted_terms_at,
  updated_at = excluded.updated_at;
