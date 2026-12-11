import React from 'react';
import { Head } from '@inertiajs/react';

export default function GuestLayout({ title, description, children }) {
  return (
    <div className="flex min-h-screen flex-col items-center justify-center bg-gray-50 p-6 font-outfit dark:bg-gray-900">
      <Head title={title} />

      <div className="w-full max-w-md">
        <div className="mb-6 text-center">
          <h1 className="cms--title">{title}</h1>
          {description && <p className="mt-2 text-sm text-gray-500 dark:text-gray-400">{description}</p>}
        </div>

        <div className="content-box">{children}</div>

        <p className="mt-6 text-center text-sm">
          <a href="/" className="text-brand-500 hover:text-brand-600">
            Back to website
          </a>
        </p>
      </div>
    </div>
  );
}
