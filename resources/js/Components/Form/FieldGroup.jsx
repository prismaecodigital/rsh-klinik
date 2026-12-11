import React from 'react';
import clsx from 'clsx';
import { CircleAlert } from 'lucide-react';

export default function FieldGroup({ label, required = false, errors = [], className, children }) {
  const messages = errors.filter(Boolean);

  return (
    <div className={clsx('w-full', className)}>
      {label && (
        <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
          {label}
          {required && <span className="ms-1 text-red-500">*</span>}
        </label>
      )}
      {children}
      {messages.map((message, index) => (
        <p key={index} className="mt-1.5 flex items-center gap-1 text-xs text-red-500">
          <CircleAlert className="size-3.5 shrink-0" /> {message}
        </p>
      ))}
    </div>
  );
}

