import React, { useRef, useState } from 'react';
import { Search, X } from 'lucide-react';

export default function SearchInput({ value: initial = '', onSearch, placeholder = 'Search...' }) {
  const [value, setValue] = useState(initial);
  const timer = useRef(null);

  const handleChange = (next) => {
    setValue(next);
    clearTimeout(timer.current);
    timer.current = setTimeout(() => onSearch(next), 500);
  };

  const clear = () => {
    setValue('');
    clearTimeout(timer.current);
    onSearch('');
  };

  return (
    <div className="relative">
      <span className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
        <Search className="size-4" />
      </span>
      <input
        type="text"
        value={value}
        onChange={(event) => handleChange(event.target.value)}
        placeholder={placeholder}
        className="h-11 w-full min-w-[220px] rounded-lg border border-gray-300 bg-white py-2.5 pl-11 pr-9 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
      />
      {value && (
        <button
          type="button"
          onClick={clear}
          aria-label="Clear search"
          className="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
        >
          <X className="size-4" />
        </button>
      )}
    </div>
  );
}

