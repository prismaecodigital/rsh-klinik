import React from 'react';
import clsx from 'clsx';
import { Link } from '@inertiajs/react';
import NavMenu from './Nav/NavMenu';
import { useSidebar } from '@/Context/SidebarContext';

const logo = '/images/logo-rsh-klinik.png';

export default function Sidebar() {
  const { expanded, mobileOpen, showContent, setHovered, closeMobile } = useSidebar();

  return (
    <>
      {mobileOpen && <div className="fixed inset-0 z-40 bg-gray-900/50 xl:hidden" onClick={closeMobile} />}

      <aside
        onMouseEnter={() => !expanded && setHovered(true)}
        onMouseLeave={() => setHovered(false)}
        className={clsx(
          'fixed inset-y-0 left-0 z-50 flex h-screen flex-col border-r border-gray-200 bg-white text-gray-900 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900',
          showContent ? 'w-[290px]' : 'w-[90px]',
          mobileOpen ? 'translate-x-0' : '-translate-x-full xl:translate-x-0',
        )}
      >
        <div className={clsx('flex px-5 pb-8 pt-5', showContent ? 'justify-start' : 'justify-center')}>
          <Link href={route('cms.dashboard')} aria-label="Klinik RUKUN Medika Sentul">
            <img
              src={logo}
              alt="Klinik RUKUN Medika Sentul"
              className={clsx('object-contain', showContent ? 'h-10 w-[150px] object-left' : 'size-10 object-left')}
            />
          </Link>
        </div>

        <div className="no-scrollbar flex flex-1 flex-col overflow-y-auto px-5">
          <NavMenu show={showContent} />
        </div>

        {showContent && (
          <p className="px-5 pb-5 text-xs text-gray-400">&copy; {new Date().getFullYear()} Klinik RUKUN Medika</p>
        )}
      </aside>
    </>
  );
}
