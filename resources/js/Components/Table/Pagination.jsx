import React from 'react';
import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import clsx from 'clsx';

const linkClass =
  'flex items-center justify-center gap-1 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-brand-500/[0.08] hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-500 [&.active]:bg-brand-500/[0.08] [&.active]:font-medium [&.active]:text-brand-500 dark:[&.active]:text-brand-500';

const disabledClass = 'cursor-not-allowed text-gray-300 dark:text-gray-700';

export default function Pagination({ pagination }) {
  const links = Array.isArray(pagination?.meta?.links)
    ? pagination.meta.links
    : Array.isArray(pagination?.links)
      ? pagination.links
      : [];

  if (links.length <= 3) {
    return null;
  }

  const [prev, ...rest] = links;
  const next = rest.pop();

  const renderLink = (link, content) =>
    link.url === null ? (
      <span className={clsx(linkClass, disabledClass)} dangerouslySetInnerHTML={{ __html: content }} />
    ) : (
      <Link
        href={link.url}
        preserveScroll
        className={clsx(linkClass, link.active && 'active')}
        dangerouslySetInnerHTML={{ __html: content }}
      />
    );

  return (
    <nav className="flex items-center justify-center border-t border-gray-100 px-4 pt-4 dark:border-gray-800">
      <div className="flex flex-wrap items-center gap-0.5">
        {renderLink(prev, `<span class="hidden sm:inline-flex">‹ Previous</span><span class="sm:hidden">‹</span>`)}
        {rest.map((link) => renderLink(link, link.label))}
        {renderLink(next, `<span class="hidden sm:inline-flex">Next ›</span><span class="sm:hidden">›</span>`)}
      </div>
    </nav>
  );
}

