import React from 'react';
import clsx from 'clsx';

const inputClass =
  'h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 disabled:cursor-default disabled:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 dark:disabled:bg-white/[0.03]';

export default function TextInput({ label, required = false, type = 'text', className, errors = [], ...props }) {
  return (
    <div className={clsx('w-full', className)}>
      {label && (
        <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
          {label}
          {required && <span className="ms-1 text-red-500">*</span>}
        </label>
      )}
      <input type={type} className={inputClass} {...props} />
      {errors.filter(Boolean).map((message, index) => (
        <p key={index} className="mt-1.5 text-xs text-red-500">
          {message}
        </p>
      ))}
    </div>
  );
}

