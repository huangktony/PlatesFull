-- Create a table for storing booking quotes
create table public.lkp_booking (
  id uuid default gen_random_uuid() primary key,
  created_at timestamp with time zone default timezone('utc'::text, now()) not null,
  
  -- Step 1: Event Type
  event_type text,
  
  -- Step 2: Occasion
  occasion text,
  
  -- Step 3: Location (Postcode or City)
  location text,
  
  -- Step 4: Experience Type (Personal Chef / Party Helper)
  experience_type text,
  
  -- Step 5: Guest Count (e.g., "2 guests ($130+)")
  guest_count text,
  
  -- Step 6: Meal Timing (Brunch, Lunch, Dinner)
  meal_timing text,
  
  -- Step 7: Cuisine Preferences
  cuisine_preferences text,
  
  -- Step 8: Event Date
  event_date date,
  
  -- Step 9: Dietary Restrictions
  dietary_restrictions text,
  
  -- Step 10: Package Type
  package_type text,
  
  -- Step 11: Additional Details
  additional_details text,
  
  -- User ID link (optional, if authenticated users create bookings)
  user_id uuid references auth.users(id)
);

-- Turn on Row Level Security
alter table public.lkp_booking enable row level security;

-- Allow anyone to insert (since new users might be getting quotes)
-- Adjust this policy based on actual auth requirements
create policy "Enable insert for anyone" 
on public.lkp_booking for insert 
with check (true);

-- Allow users to view their own bookings
create policy "Users can view own bookings"
on public.lkp_booking for select
using (auth.uid() = user_id);
