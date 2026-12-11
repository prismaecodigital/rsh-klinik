import React from 'react';
import { Link } from '@inertiajs/react';
import { Check, Plus, Trash2 } from 'lucide-react';
import clsx from 'clsx';

export function CreateButton({ link, text = 'Create' }) {
  return (
    <Link
      href={link}
      className="inline-flex h-10 items-center justify-center gap-2 rounded-[10px] bg-brand-500 px-4 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600"
    >
      <Plus className="size-4" /> {text}
    </Link>
  );
}

export function SaveButton({ processing = false }) {
  return (
    <button
      type="submit"
      disabled={processing}
      className="inline-flex h-10 items-center justify-center gap-2 rounded-[10px] bg-brand-500 px-4 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 disabled:bg-brand-200"
    >
      <Check className="size-4" /> {processing ? 'Saving...' : 'Save'}
    </button>
  );
}

export function CancelButton({ onClick }) {
  return (
    <button
      type="button"
      onClick={onClick}
      className="inline-flex h-10 items-center justify-center rounded-[10px] border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/50"
    >
      Cancel
    </button>
  );
}

export function DeleteIconButton({ onClick, title = 'Delete' }) {
  return (
    <button
      type="button"
      onClick={onClick}
      title={title}
      aria-label={title}
      className={clsx(
        'inline-flex size-9 items-center justify-center rounded-lg border border-gray-300 bg-white text-red-500 shadow-theme-xs transition',
        'hover:border-red-300 hover:bg-red-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-red-800 dark:hover:bg-red-500/10',
      )}
    >
      <Trash2 className="size-4" />
    </button>
  );
}

