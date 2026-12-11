import React from 'react';
import clsx from 'clsx';

const Checkbox = React.forwardRef(({ label, className, ...props }, ref) => (
  <label className={clsx('flex cursor-pointer items-center gap-3 text-sm font-medium text-gray-700 dark:text-gray-400', className)}>
    <input
      ref={ref}
      type="checkbox"
      className="size-5 rounded-md border-gray-300 text-brand-500 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900"
      {...props}
    />
    {label && <span>{label}</span>}
  </label>
));

Checkbox.displayName = 'Checkbox';

export default Checkbox;

