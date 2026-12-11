import React from 'react';
import { Menu, X } from 'lucide-react';
import ThemeToggle from './ThemeToggle';
import UserDropdown from './UserDropdown';
import { useSidebar } from '@/Context/SidebarContext';

export default function Header() {
  const { toggle, mobileOpen } = useSidebar();

  return (
    <header className="sticky top-0 z-40 flex w-full border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900">
      <div className="flex grow items-center justify-between gap-2 border-b border-gray-200 px-3 py-3 xl:border-b-0 xl:px-6 xl:py-4 dark:border-gray-800">
        <button
          type="button"
          onClick={toggle}
          aria-label="Toggle sidebar"
          className="inline-flex size-10 items-center justify-center rounded-lg border border-gray-300 bg-transparent text-gray-500 shadow-theme-xs hover:bg-gray-50 lg:size-11 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-800"
        >
          {mobileOpen ? <X className="size-6" /> : <Menu className="size-6" />}
        </button>

        <div className="flex items-center gap-2 2xsm:gap-3">
          <ThemeToggle />
          <UserDropdown />
        </div>
      </div>
    </header>
  );
}
