import React from 'react';
import { ArrowDown, ArrowUp } from 'lucide-react';
import Badge from './Badge';

export default function MetricCard({ icon, title, value, change, direction = 'up' }) {
  return (
    <div className="content-box">
      <div className="flex size-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white/90 [&>svg]:size-6">
        {icon}
      </div>

      <div className="mt-5 flex items-end justify-between">
        <div>
          <span className="text-sm text-gray-500 dark:text-gray-400">{title}</span>
          <h4 className="mt-2 text-title-sm font-bold text-gray-800 dark:text-white/90">{value}</h4>
        </div>

        {change && (
          <Badge color={direction === 'down' ? 'error' : 'success'}>
            {direction === 'down' ? <ArrowDown className="size-3.5" /> : <ArrowUp className="size-3.5" />}
            {change}
          </Badge>
        )}
      </div>
    </div>
  );
}
