import React from 'react';
import { Link } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import Table from '@/Components/Table/Table';
import Pagination from '@/Components/Table/Pagination';
import HorizontalNav from '@/Components/Nav/HorizontalNav';
import ConfirmDelete from '@/Components/Notification/ConfirmDelete';
import Can from '@/Components/Can';
import { CreateButton } from '@/Components/Button/Buttons';

function FaqIndex({ faqs, faqCategories, filters = {} }) {
  const rows = faqs.data ?? faqs;
  const activeCategory = filters.category ?? 'all';

  return (
    <>
      <Breadcrumb title="FAQs" pageName="List" />

      <HorizontalNav
        links={[
          { value: 'all', label: 'All', href: route('cms.faqs.index', { category: 'all' }) },
          ...faqCategories.map((category) => ({
            value: category,
            label: category,
            href: route('cms.faqs.index', { category }),
          })),
        ]}
        active={activeCategory}
      />

      <div className="content-box">
        <div className="mb-5 flex flex-wrap items-center justify-between gap-3">
          <h3 className="cms--sub-heading">All FAQs</h3>
          <Can permission="faqs.create">
            <CreateButton link={route('cms.faqs.create')} text="New FAQ" />
          </Can>
        </div>

        <Table
          columns={[
            {
              label: 'Question',
              render: (faq) => <span className="font-medium text-gray-800 dark:text-white/90">{faq.question.en}</span>,
            },
            { label: 'Category', key: 'category' },
            {
              label: '',
              className: 'w-24',
              render: (faq) => (
                <div className="flex items-center justify-end gap-2">
                  <Can permission="faqs.edit">
                    <Link
                      href={route('cms.faqs.edit', faq.id)}
                      title="Edit"
                      aria-label="Edit"
                      className="inline-flex size-9 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-600 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/50"
                    >
                      <Pencil className="size-4" />
                    </Link>
                  </Can>
                  <Can permission="faqs.delete">
                    <ConfirmDelete href={route('cms.faqs.destroy', faq.id)} item={`FAQ "${faq.question.en}"`} />
                  </Can>
                </div>
              ),
            },
          ]}
          rows={rows}
          emptyText="No FAQs found"
        />

        <Pagination pagination={faqs} />
      </div>
    </>
  );
}

FaqIndex.layout = (page) => <DashboardLayout title="FAQs" children={page} />;

export default FaqIndex;

