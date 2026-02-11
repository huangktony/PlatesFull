# Supabase Auth Setup – Summary

Quick reference for the Supabase auth integration on the Login and SignUp pages.

---

## What Was Done

### 1. Supabase Client (`src/lib/supabase.js`)

- Uses `createClient(url, anonKey)` from `@supabase/supabase-js`
- Reads `VITE_SUPABASE_URL` and `VITE_SUPABASE_ANON_KEY` from env
- Only creates a client if both vars are set; otherwise returns `null` so the app doesn’t break
- `isSupabaseConfigured()` checks if Supabase is ready

### 2. Auth Service (`src/lib/auth.js`)

Central place for auth logic that the Login/SignUp pages call:

| Function | Purpose |
|----------|---------|
| `login(email, password)` | Calls `supabase.auth.signInWithPassword()` |
| `signUp(email, password, metadata)` | Calls `supabase.auth.signUp()` with optional user metadata (name, phone, address, etc.) |
| `signOut()` | Calls `supabase.auth.signOut()` |

Returns `{ data, error }` so callers can handle success and errors.

### 3. Login Page (`src/pages/Login.jsx`)

- **Controlled form**: `useState` for `email` and `password`
- **Handler**: `handleSubmit` → `login(email, password)` from auth service
- **Loading**: Disables inputs and shows "Logging in…" while the request runs
- **Errors**: Shows Supabase error message in `.auth-error` block
- **Redirect**: `useNavigate()` redirects to `/` on success

### 4. SignUp Page (`src/pages/SignUp.jsx`)

- **Password field**: Required by Supabase; was not present before
- **Controlled form**: Single `formData` object for all fields
- **Metadata**: Sends profile data (`full_name`, `first_name`, `last_name`, `phone`, `address`, `city`, `postcode`) as user metadata in `signUp()`
- **Handler**: `handleSubmit` → `signUp(email, password, metadata)`
- **Loading**: Disables form and shows "Creating account…"
- **Errors**: Same pattern as Login
- **Redirect**: Redirects to `/` on success

### 5. Configuration

- **`.env.example`**: Template with `VITE_SUPABASE_URL` and `VITE_SUPABASE_ANON_KEY`
- **`.gitignore`**: `.env` and `.env.local` added to avoid committing secrets
- **`.auth-error`** (App.css): Red error box styling

---

## Integration Points (for future changes)

1. **Env vars** – Add `VITE_SUPABASE_URL` and `VITE_SUPABASE_ANON_KEY` to `.env`; they come from Supabase project settings.
2. **Auth service** – All Supabase auth calls live in `src/lib/auth.js`. Adjust logic there.
3. **User metadata** – SignUp sends profile fields in `options.data`; Supabase stores them in `user.user_metadata`. You can also sync to a `profiles` table via triggers.
4. **Protected routes** – You can add route guards using `supabase.auth.getUser()` or `supabase.auth.onAuthStateChange()`.
5. **Sign out** – Header/UI can call `signOut()` from the auth service when you add logged-in state.

---

## Quick Talking Points

- Supabase client is created only when env vars are set.
- Auth logic is isolated in `src/lib/auth.js` so the UI and Supabase are decoupled.
- Login uses email + password with `signInWithPassword`.
- SignUp uses `signUp()` and passes profile data as `options.data`.
- Forms are controlled, and errors are surfaced and styled.
- After Supabase env vars are added, auth works without further UI changes.
