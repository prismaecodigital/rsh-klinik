import React from 'react';
import { Link } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';

export default function Breadcrumb({ title, pageName, prevPage = [] }) {
  return (
    <div className="mb-6 flex flex-wrap items-center justify-between gap-3">
      <h2 className="cms--title">{title}</h2>

      <nav>
        <ol className="flex flex-wrap items-center gap-1.5 text-sm">
          {prevPage.map((crumb) => (
            <li key={crumb.text} className="flex items-center gap-1.5">
              <Link href={crumb.link} className="text-gray-500 hover:text-gray-700 dark:text-gray-400">
                {crumb.text}
              </Link>
              <ChevronRight className="size-4 text-gray-400" />
            </li>
          ))}
          <li className="text-gray-800 dark:text-white/90">{pageName}</li>
        </ol>
      </nav>
    </div>
  );
}
