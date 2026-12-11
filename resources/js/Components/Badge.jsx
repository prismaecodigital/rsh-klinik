import React from 'react';
import clsx from 'clsx';

const colors = {
  primary: 'bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400',
  success: 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
  error: 'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500',
  warning: 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-orange-400',
  info: 'bg-sky-50 text-sky-500 dark:bg-sky-500/15 dark:text-sky-500',
  gray: 'bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-white/80',
};

export default function Badge({ color = 'primary', className, children }) {
  return (
    <span className={clsx('inline-flex h-6 w-fit items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-0.5 text-sm font-medium', colors[color], className)}>
      {children}
    </span>
  );
}
