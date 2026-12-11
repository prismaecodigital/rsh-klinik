import React from 'react';
import { Link } from '@inertiajs/react';
import { ShieldOff } from 'lucide-react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Button from '@/Components/Button';

function Forbidden({ title = 'No access' }) {
  return (
    <div className="content-box py-16 text-center">
      <div className="mx-auto flex size-12 items-center justify-center rounded-xl bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-white/90">
        <ShieldOff className="size-6" />
      </div>
      <h1 className="mt-5 text-title-lg font-bold text-gray-800 dark:text-white/90">{title}</h1>
      <p className="mt-2 text-sm text-gray-500 dark:text-gray-400">You do not have permission to view this page.</p>
      <div className="mt-6">
        <Button as={Link} href={route('cms.dashboard')}>
          Back to dashboard
        </Button>
      </div>
    </div>
  );
}

Forbidden.layout = (page) => <DashboardLayout title="No access" children={page} />;

export default Forbidden;
