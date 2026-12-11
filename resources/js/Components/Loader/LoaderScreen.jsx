import React from 'react';

export default function LoaderScreen() {
  return (
    <div className="fixed inset-0 z-99999 flex items-center justify-center bg-white/70 dark:bg-gray-900/70">
      <div className="size-12 animate-spin rounded-full border-4 border-brand-200 border-t-brand-500" aria-label="Loading" />
    </div>
  );
}
