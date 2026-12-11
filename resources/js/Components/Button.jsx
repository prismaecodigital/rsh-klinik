import React from 'react';
import clsx from 'clsx';

const base =
  'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-[10px] text-sm font-medium transition focus:outline-none disabled:cursor-not-allowed [&_svg]:shrink-0';

const variants = {
  primary: 'bg-brand-500 text-white shadow-theme-xs hover:bg-brand-600 focus:ring-[3px] focus:ring-brand-500/20 disabled:bg-brand-200',
  outline:
    'border border-gray-300 bg-white text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 focus:ring-[3px] focus:ring-gray-300/50 disabled:text-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50',
  ghost: 'bg-transparent text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700/50',
  danger: 'bg-red-500 text-white shadow-theme-xs hover:bg-red-600 focus:ring-[3px] focus:ring-red-500/20 disabled:bg-red-200',
};

const sizes = {
  sm: 'h-9 rounded-lg px-4 py-2',
  md: 'h-10 px-4 py-2.5',
  lg: 'h-11 px-5 py-3',
  icon: 'size-10',
  'icon-sm': 'size-9 rounded-lg',
};

export default function Button({ as: Tag = 'button', variant = 'primary', size = 'md', className, ...props }) {
  return <Tag className={clsx(base, variants[variant], sizes[size], className)} {...props} />;
}
