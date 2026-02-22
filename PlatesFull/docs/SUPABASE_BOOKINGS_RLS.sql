-- Enable RLS
ALTER TABLE lkp_booking ENABLE ROW LEVEL SECURITY;

-- Allow anyone (including anonymous) to insert bookings
-- Ideally, create separate policies for anon vs authenticated if you want to track user_id strictly
CREATE POLICY "Enable insert for everyone" 
ON "public"."lkp_booking" 
FOR INSERT 
TO public 
WITH CHECK (true);

-- Allow users to view their own bookings associated by user_id
-- (For anonymous users, they won't be able to query back their rows unless you return the ID and store it in session/local storage, but insert is the main issue here)
CREATE POLICY "Users can view own bookings" 
ON "public"."lkp_booking" 
FOR SELECT 
TO public 
USING (auth.uid() = user_id);

-- Optional: Allow service_role (backend admin) to do everything (usually automatic)
