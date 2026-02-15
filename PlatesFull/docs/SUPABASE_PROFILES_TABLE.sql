-- =============================================================================
-- PROFILES TABLE + TRIGGERS
-- Run this entire file in Supabase Dashboard → SQL Editor (once, or when changing schema/triggers).
-- For existing users with empty profiles, run docs/SUPABASE_PROFILES_BACKFILL.sql once.
-- =============================================================================

create table if not exists public.profiles (
  id uuid primary key references auth.users(id) on delete cascade,
  email text not null,
  first_name text not null,
  last_name text not null,
  phone_country_code text default '+1',
  phone_number text,
  address_line_1 text,
  address_line_2 text,
  city text,
  postal_code text,
  state text,
  country text default 'United States Of America',
  accepted_terms_at timestamptz,
  created_at timestamptz default now(),
  updated_at timestamptz default now()
);

alter table public.profiles enable row level security;

drop policy if exists "Users can insert own profile" on public.profiles;
drop policy if exists "Users can view own profile" on public.profiles;
drop policy if exists "Users can update own profile" on public.profiles;
create policy "Users can view own profile"
  on public.profiles for select
  using (auth.uid() = id);
create policy "Users can update own profile"
  on public.profiles for update
  using (auth.uid() = id);


-- Sync auth.users (and user_metadata) to public.profiles.
-- Uses upsert so we handle both INSERT (metadata sometimes empty) and UPDATE (metadata filled later).
create or replace function public.handle_new_user()
returns trigger
language plpgsql
security definer
set search_path = public
as $$
declare
  meta jsonb;
begin
  meta := coalesce(new.raw_user_meta_data, '{}'::jsonb);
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
    accepted_terms_at
  ) values (
    new.id,
    new.email,
    coalesce(meta->>'first_name', ''),
    coalesce(meta->>'last_name', ''),
    coalesce(meta->>'phone_country_code', '+1'),
    nullif(trim(meta->>'phone_number'), ''),
    nullif(trim(meta->>'address_line_1'), ''),
    nullif(trim(meta->>'address_line_2'), ''),
    nullif(trim(meta->>'city'), ''),
    nullif(trim(meta->>'postal_code'), ''),
    nullif(trim(meta->>'state'), ''),
    coalesce(nullif(trim(meta->>'country'), ''), 'United States Of America'),
    case when (meta->>'accepted_terms_at') is not null and (meta->>'accepted_terms_at') <> '' then (meta->>'accepted_terms_at')::timestamptz else null end
  )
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
    updated_at = now();
  return new;
end;
$$;

drop trigger if exists on_auth_user_created on auth.users;
create trigger on_auth_user_created
  after insert on auth.users
  for each row execute function public.handle_new_user();

-- Also run on UPDATE: Supabase sometimes writes user_metadata in a follow-up UPDATE, so profile gets filled then.
drop trigger if exists on_auth_user_updated on auth.users;
create trigger on_auth_user_updated
  after update on auth.users
  for each row execute function public.handle_new_user();

-- Optional: trigger to keep updated_at in sync
create or replace function public.set_updated_at()
returns trigger as $$
begin
  new.updated_at = now();
  return new;
end;
$$ language plpgsql;

drop trigger if exists profiles_updated_at on public.profiles;
create trigger profiles_updated_at
  before update on public.profiles
  for each row execute function public.set_updated_at();
