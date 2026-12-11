import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import Badge from '@/Components/Badge';

function SubmissionShow({ submission }) {
  const detail = submission?.data ?? submission;

  const fields = [
    { label: 'Name', value: detail.name },
    { label: 'Phone', value: detail.phone_number },
    { label: 'Source', value: detail.source, badge: true },
    { label: 'Hash ID', value: detail.hash_id },
    { label: 'Submitted', value: detail.created_at },
  ];

  return (
    <>
      <Breadcrumb title="Submission detail" pageName={detail.name ?? 'Detail'} prevPage={[{ text: 'Submissions', link: route('cms.submissions.index') }]} />

      <div className="content-box max-w-2xl">
        <h3 className="cms--sub-heading mb-5">{detail.name}</h3>

        <dl className="flex flex-col gap-4">
          {fields.map((field) => (
            <div key={field.label} className="flex flex-col gap-1 border-b border-gray-100 pb-4 last:border-0 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
              <dt className="text-sm font-medium text-gray-500 dark:text-gray-400">{field.label}</dt>
              <dd className="text-sm text-gray-800 dark:text-white/90">
                {field.badge ? <Badge color="info">{field.value}</Badge> : field.value ?? '—'}
              </dd>
            </div>
          ))}
        </dl>

        {detail.payload && Object.keys(detail.payload).length > 0 && (
          <div className="mt-6">
            <h4 className="mb-3 text-sm font-semibold text-gray-800 dark:text-white/90">Payload</h4>
            <dl className="flex flex-col gap-3 rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50">
              {Object.entries(detail.payload).map(([key, value]) => (
                <div key={key} className="flex flex-col gap-0.5 sm:flex-row sm:justify-between">
                  <dt className="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">{key}</dt>
                  <dd className="text-sm text-gray-800 dark:text-white/90">{typeof value === 'object' ? JSON.stringify(value) : String(value)}</dd>
                </div>
              ))}
            </dl>
          </div>
        )}
      </div>
    </>
  );
}

SubmissionShow.layout = (page) => <DashboardLayout title="Submission detail" children={page} />;

export default SubmissionShow;

