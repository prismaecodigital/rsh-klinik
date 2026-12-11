import React from 'react';
import ReactSelect, { components } from 'react-select';
import clsx from 'clsx';
import { Check, ChevronDown, Search, X } from 'lucide-react';
import { brand } from '@/Utils/themeTokens';

const selectStyles = {
  control: (styles, { isFocused, isDisabled }) => ({
    ...styles,
    minHeight: '44px',
    height: '44px',
    boxShadow: 'none',
    borderRadius: '10px',
    borderWidth: '1px',
    borderColor: isFocused ? brand[300] : 'var(--rs-border)',
    backgroundColor: isDisabled ? 'var(--rs-control-disabled-bg)' : 'var(--rs-bg)',
    '&:hover': { borderColor: isFocused ? brand[300] : 'var(--rs-border)' },
  }),
  valueContainer: (styles) => ({ ...styles, paddingLeft: '16px', paddingRight: '4px' }),
  input: (styles) => ({ ...styles, margin: 0, paddingBottom: 0, paddingTop: 0, color: 'var(--rs-text)' }),
  singleValue: (styles) => ({ ...styles, color: 'var(--rs-text)' }),
  placeholder: (styles) => ({ ...styles, margin: 0, color: 'var(--rs-placeholder)' }),
  indicatorsContainer: (styles) => ({ ...styles, paddingRight: '12px' }),
  option: (styles, { isSelected }) => ({
    ...styles,
    color: isSelected ? 'var(--rs-option-selected-text)' : 'var(--rs-option-text)',
    backgroundColor: isSelected ? 'var(--rs-option-selected-bg)' : 'transparent',
    '&:hover': { backgroundColor: 'var(--rs-option-hover-bg)' },
    cursor: 'pointer',
  }),
  menuList: (styles) => ({ ...styles, backgroundColor: 'var(--rs-menu-bg)', borderRadius: '12px' }),
  menuPortal: (styles) => ({ ...styles, zIndex: 9999 }),
};

const selectClassNames = {
  control: () => 'border-gray-300 [--rs-bg:var(--color-white)] [--rs-border:var(--color-gray-300)] [--rs-text:var(--color-gray-800)] dark:[--rs-bg:var(--color-gray-900)] dark:[--rs-border:var(--color-gray-700)] dark:[--rs-text:var(--color-white)] dark:[--rs-control-disabled-bg:var(--color-gray-800)]',
  valueContainer: () => '[--rs-placeholder:var(--color-gray-400)] dark:[--rs-placeholder:var(--color-white/30)]',
  menuList: () => 'border border-gray-200 shadow-theme-lg [--rs-menu-bg:var(--color-white)] [--rs-option-text:var(--color-gray-700)] [--rs-option-hover-bg:var(--color-gray-100)] dark:[--rs-menu-bg:var(--color-gray-800)] dark:[--rs-option-text:var(--color-gray-400)] dark:[--rs-option-hover-bg:var(--color-white/5)]',
  option: () => '[--rs-option-selected-bg:var(--color-brand-500)] [--rs-option-selected-text:var(--color-white)]',
};

const ChevronIcon = () => <ChevronDown className="size-5 text-gray-400" />;

const types = {
  search: { placeholder: 'Type to search...', isSearchable: true, isClearable: false, DropdownIndicator: ChevronIcon },
  dropdown: { placeholder: 'Choose an option...', isSearchable: false, isClearable: false, DropdownIndicator: ChevronIcon },
  clear: { placeholder: 'All', isSearchable: false, isClearable: true, DropdownIndicator: ChevronIcon },
  required: { placeholder: 'Select an option', isSearchable: false, isClearable: false, DropdownIndicator: ChevronIcon },
};

export default function Select({ label, required = false, type = 'search', className, errors = [], ...props }) {
  const preset = types[type] || types.search;

  return (
    <div className={clsx('w-full', className)}>
      {label && (
        <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
          {label}
          {required && <span className="ms-1 text-red-500">*</span>}
        </label>
      )}
      <ReactSelect
        isSearchable={preset.isSearchable}
        isClearable={preset.isClearable}
        placeholder={preset.placeholder}
        components={{ DropdownIndicator: preset.DropdownIndicator, IndicatorSeparator: null }}
        styles={selectStyles}
        classNames={selectClassNames}
        menuPortalTarget={typeof document !== 'undefined' ? document.body : null}
        {...props}
      />
      {errors.filter(Boolean).map((message, index) => (
        <p key={index} className="mt-1.5 text-xs text-red-500">
          {message}
        </p>
      ))}
    </div>
  );
}

export { Check, Search, X, components };

