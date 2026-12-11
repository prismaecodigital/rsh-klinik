import React from 'react';
import { Link } from '@inertiajs/react';
import clsx from 'clsx';

export default function HorizontalNav({ links = [], active }) {
  return (
    <div className="mb-4 flex flex-wrap gap-2">
      {links.map((link) => {
        const isActive = String(link.value) === String(active);

        return (
          <Link
            key={link.value}
            href={link.href}
            preserveScroll
            className={clsx(
              'inline-flex items-center rounded-lg border px-4 py-2 text-sm font-medium transition',
              isActive
                ? 'border-brand-500 bg-brand-50 text-brand-500 dark:border-brand-500 dark:bg-brand-500/[0.12] dark:text-brand-400'
                : 'border-gray-300 bg-white text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/50',
            )}
          >
            {link.label}
          </Link>
        );
      })}
    </div>
  );
}

