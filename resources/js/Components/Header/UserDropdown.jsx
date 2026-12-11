import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { ChevronDown, LogOut } from 'lucide-react';
import ClickOutside from '@/Components/ClickOutside';
import Badge from '@/Components/Badge';

export default function UserDropdown() {
  const user = usePage().props.auth.user;
  const [open, setOpen] = useState(false);

  return (
    <ClickOutside onClick={() => setOpen(false)} className="relative">
      <button type="button" onClick={() => setOpen(!open)} className="flex items-center text-gray-700 dark:text-gray-400">
        <span className="me-3 flex size-11 items-center justify-center rounded-lg bg-brand-50 text-sm font-semibold uppercase text-brand-500 dark:bg-brand-500/15">
          {user.username.slice(0, 2)}
        </span>
        <span className="me-1 hidden text-sm font-medium sm:block">{user.username}</span>
        <ChevronDown className={`size-5 transition-transform ${open ? 'rotate-180' : ''}`} />
      </button>

      {open && (
        <div className="absolute right-0 z-50 mt-3 w-[260px] rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
          <div className="px-3 py-2">
            <span className="block text-sm font-medium text-gray-700 dark:text-gray-400">{user.username}</span>
            <span className="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">{user.email}</span>
            <Badge color={user.is_superadmin ? 'primary' : 'gray'} className="mt-2">
              {user.is_superadmin ? 'Superadmin' : 'Staff'}
            </Badge>
          </div>

          <Link
            href={route('logout')}
            method="post"
            as="button"
            className="mt-2 flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-white/5"
          >
            <LogOut className="size-5" /> Log out
          </Link>
        </div>
      )}
    </ClickOutside>
  );
}
