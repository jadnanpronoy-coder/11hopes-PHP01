-- 11HOPES Supabase schema. Run in Supabase SQL Editor.
create extension if not exists pgcrypto;
create table if not exists public.profiles (
 id uuid primary key references auth.users(id) on delete cascade,
 email text unique,
 full_name text not null default '',
 phone text,
 company text,
 bio text,
 avatar_url text,
 account_type text not null default 'user' check (account_type in ('user','developer')),
 developer_status text not null default 'not_applied' check (developer_status in ('not_applied','pending','approved','rejected')),
 created_at timestamptz not null default now(), updated_at timestamptz not null default now()
);
create table if not exists public.developer_applications (
 id uuid primary key default gen_random_uuid(),
 user_id uuid not null unique references auth.users(id) on delete cascade,
 full_name text not null, email text not null, portfolio_url text, skills text,
 application_status text not null default 'pending' check (application_status in ('pending','approved','rejected')),
 reviewed_by uuid references auth.users(id), reviewed_at timestamptz, created_at timestamptz not null default now()
);
create table if not exists public.inquiries (
 id uuid primary key default gen_random_uuid(), user_id uuid references auth.users(id) on delete set null,
 name text not null, email text not null, phone text, company text, service text, message text not null,
 consent boolean not null default false, source_url text, language text default 'en', created_at timestamptz not null default now()
);
create index if not exists inquiries_created_at_idx on public.inquiries(created_at desc);
create index if not exists applications_status_idx on public.developer_applications(application_status,created_at);

create or replace function public.handle_new_user() returns trigger language plpgsql security definer set search_path=public as $$
begin
 insert into public.profiles(id,email,full_name,account_type)
 values(new.id,new.email,coalesce(new.raw_user_meta_data->>'full_name',''), 'user')
 on conflict(id) do update set email=excluded.email,full_name=excluded.full_name;
 return new;
end; $$;
drop trigger if exists on_auth_user_created_profile on auth.users;
create trigger on_auth_user_created_profile after insert on auth.users for each row execute procedure public.handle_new_user();

create or replace function public.set_updated_at() returns trigger language plpgsql as $$ begin new.updated_at=now(); return new; end; $$;
drop trigger if exists profiles_updated_at on public.profiles;
create trigger profiles_updated_at before update on public.profiles for each row execute procedure public.set_updated_at();

alter table public.profiles enable row level security;
alter table public.developer_applications enable row level security;
alter table public.inquiries enable row level security;
-- Admin identity is read only from auth.users.app_metadata (not user-editable user_metadata).
create or replace function public.is_11hopes_admin() returns boolean language sql stable security definer set search_path=public as $$
 select coalesce((auth.jwt()->'app_metadata'->>'role')='admin',false);
$$;
-- Profile owners can read and update only their own profile; admin can review all.
drop policy if exists "profile select own or admin" on public.profiles;
create policy "profile select own or admin" on public.profiles for select to authenticated using (auth.uid()=id or public.is_11hopes_admin());
drop policy if exists "profile update own" on public.profiles;
create policy "profile update own" on public.profiles for update to authenticated using (auth.uid()=id) with check (auth.uid()=id);
revoke update on public.profiles from authenticated;
grant update(full_name,phone,company,bio,avatar_url) on public.profiles to authenticated;
-- A new developer application updates the profile pending state server-side.
create or replace function public.mark_developer_pending() returns trigger language plpgsql security definer set search_path=public as $$ begin update public.profiles set developer_status='pending' where id=new.user_id and account_type='user'; return new; end; $$;
drop trigger if exists developer_application_pending on public.developer_applications;
create trigger developer_application_pending after insert or update of application_status on public.developer_applications for each row when (new.application_status='pending') execute procedure public.mark_developer_pending();
-- Users may submit an application for themselves; only admins can read and review all applications.
drop policy if exists "application submit own" on public.developer_applications;
create policy "application submit own" on public.developer_applications for insert to authenticated with check (auth.uid()=user_id and application_status='pending');
drop policy if exists "application update own pending" on public.developer_applications;
create policy "application update own pending" on public.developer_applications for update to authenticated using (auth.uid()=user_id and application_status in ('pending','rejected')) with check (auth.uid()=user_id and application_status='pending');
drop policy if exists "application read own or admin" on public.developer_applications;
create policy "application read own or admin" on public.developer_applications for select to authenticated using (auth.uid()=user_id or public.is_11hopes_admin());
-- Anonymous/registered visitors can submit an enquiry; only admins can read enquiries.
drop policy if exists "public submit enquiry" on public.inquiries;
create policy "public submit enquiry" on public.inquiries for insert to anon,authenticated with check (consent=true and length(trim(name)) between 2 and 120 and length(trim(email)) between 5 and 254 and length(trim(message)) between 5 and 8000);
drop policy if exists "admin read enquiries" on public.inquiries;
create policy "admin read enquiries" on public.inquiries for select to authenticated using (public.is_11hopes_admin());

-- Admin-only RPC. Approval updates both application and profile; browser cannot self-approve.
create or replace function public.review_developer_application(p_application_id uuid,p_decision text)
returns jsonb language plpgsql security definer set search_path=public as $$
declare a public.developer_applications%rowtype;
begin
 if not public.is_11hopes_admin() then raise exception 'Administrator permission required'; end if;
 if p_decision not in ('approve','reject') then raise exception 'Invalid decision'; end if;
 select * into a from public.developer_applications where id=p_application_id for update;
 if not found then raise exception 'Application not found'; end if;
 update public.developer_applications set application_status=case when p_decision='approve' then 'approved' else 'rejected' end, reviewed_by=auth.uid(),reviewed_at=now() where id=p_application_id;
 update public.profiles set account_type=case when p_decision='approve' then 'developer' else 'user' end,developer_status=case when p_decision='approve' then 'approved' else 'rejected' end where id=a.user_id;
 return jsonb_build_object('success',true,'decision',p_decision,'user_id',a.user_id);
end; $$;
revoke all on function public.review_developer_application(uuid,text) from public,anon;
grant execute on function public.review_developer_application(uuid,text) to authenticated;

-- IMPORTANT: After creating your first owner account, set its app_metadata.role='admin'
-- from Supabase Dashboard > Authentication > Users > user > Edit app metadata.
