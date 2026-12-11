import React from 'react';
import { Info } from 'lucide-react';
import { cn } from '@/Utils/utils';

export default function Table({ columns = [], rows = [], emptyText = 'No data found' }) {
  return (
    <div className="max-w-full overflow-x-auto">
      <table className="min-w-full">
        <thead className="border-y border-gray-100 dark:border-gray-800">
          <tr>
            {columns.map((column, index) => (
              <th
                key={index}
                className={cn('px-5 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400', column.className)}
              >
                {column.label}
              </th>
            ))}
          </tr>
        </thead>
        <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
          {rows.length > 0 ? (
            rows.map((row, rowIndex) => (
              <tr key={rowIndex}>
                {columns.map((column, colIndex) => (
                  <td key={colIndex} className={cn('px-5 py-4 text-sm text-gray-600 sm:px-6 dark:text-gray-400', column.className)}>
                    {column.render ? column.render(row, rowIndex) : row[column.key]}
                  </td>
                ))}
              </tr>
            ))
          ) : (
            <tr>
              <td colSpan={columns.length} className="px-5 py-10 text-center text-sm text-gray-400 dark:text-gray-500">
                <Info className="me-2 inline size-4" />
                {emptyText}
              </td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  );
}

