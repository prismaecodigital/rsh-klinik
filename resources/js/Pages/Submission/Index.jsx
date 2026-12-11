import React from 'react';
import { Link } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import Table from '@/Components/Table/Table';
import Pagination from '@/Components/Table/Pagination';
import Badge from '@/Components/Badge';

function SubmissionIndex({ submissions }) {
  const rows = submissions.data ?? submissions;

  return (
    <>
      <Breadcrumb title="Submissions" pageName="List" />

      <div className="content-box">
        <div className="mb-5">
          <h3 className="cms--sub-heading">All submissions</h3>
        </div>

        <Table
          columns={[
            { label: 'Name', render: (item) => <span className="font-medium text-gray-800 dark:text-white/90">{item.name}</span> },
            { label: 'Phone', key: 'phone_number' },
            {
              label: 'Source',
              render: (item) => <Badge color="info">{item.source}</Badge>,
            },
            { label: 'Date', key: 'created_at' },
            {
              label: '',
              className: 'w-16',
              render: (item) => (
                <div className="flex justify-end">
                  <Link
                    href={route('cms.submissions.show', item.id)}
                    title="View"
                    aria-label="View"
                    className="inline-flex size-9 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-600 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/50"
                  >
                    <Eye className="size-4" />
                  </Link>
                </div>
              ),
            },
          ]}
          rows={rows}
          emptyText="No submissions found"
        />

        <Pagination pagination={submissions} />
      </div>
    </>
  );
}

SubmissionIndex.layout = (page) => <DashboardLayout title="Submissions" children={page} />;

export default SubmissionIndex;

