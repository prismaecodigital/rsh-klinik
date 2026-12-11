import React from 'react';
import { Link } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import Table from '@/Components/Table/Table';
import Pagination from '@/Components/Table/Pagination';
import Badge from '@/Components/Badge';
import SearchInput from '@/Components/SearchInput';
import Select from '@/Components/Form/Select';
import ConfirmDelete from '@/Components/Notification/ConfirmDelete';
import Can from '@/Components/Can';
import { CreateButton } from '@/Components/Button/Buttons';
import useIndexFilter from '@/Hook/useIndexFilter';

const statusOptions = [
  { value: 'draft', label: 'Draft' },
  { value: 'published', label: 'Published' },
];

function ArticleIndex({ articles, categories, filters = {} }) {
  const { push } = useIndexFilter();
  const rows = articles.data ?? articles;
  const categoryOptions = (categories ?? []).map((category) => ({ value: category.slug, label: category.name }));

  return (
    <>
      <Breadcrumb title="Articles" pageName="List" />

      <div className="content-box">
        <div className="mb-5 flex flex-wrap items-center justify-between gap-3">
          <h3 className="cms--sub-heading">All articles</h3>
          <div className="flex flex-wrap items-center gap-3">
            <SearchInput value={filters.search ?? ''} onSearch={(value) => push('search', value)} placeholder="Search title..." />
            <Select
              type="clear"
              className="w-40"
              options={categoryOptions}
              value={categoryOptions.find((option) => option.value === filters.category) ?? null}
              onChange={(option) => push('category', option?.value ?? null)}
            />
            <Select
              type="clear"
              className="w-36"
              options={statusOptions}
              value={statusOptions.find((option) => option.value === filters.status) ?? null}
              onChange={(option) => push('status', option?.value ?? null)}
            />
            <Can permission="articles.create">
              <CreateButton link={route('cms.articles.create')} text="New article" />
            </Can>
          </div>
        </div>

        <Table
          columns={[
            {
              label: 'Title',
              render: (article) => <span className="font-medium text-gray-800 dark:text-white/90">{article.title.en}</span>,
            },
            { label: 'Category', render: (article) => article.category ?? '—' },
            {
              label: 'Status',
              render: (article) => (
                <Badge color={article.status === 'published' ? 'success' : 'warning'}>{article.status}</Badge>
              ),
            },
            { label: 'Published', render: (article) => article.published_at ?? '—' },
            {
              label: '',
              className: 'w-24',
              render: (article) => (
                <div className="flex items-center justify-end gap-2">
                  <Can permission="articles.edit">
                    <Link
                      href={route('cms.articles.edit', article.id)}
                      title="Edit"
                      aria-label="Edit"
                      className="inline-flex size-9 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-600 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/50"
                    >
                      <Pencil className="size-4" />
                    </Link>
                  </Can>
                  <Can permission="articles.delete">
                    <ConfirmDelete href={route('cms.articles.destroy', article.id)} item={`article "${article.title.en}"`} />
                  </Can>
                </div>
              ),
            },
          ]}
          rows={rows}
          emptyText="No articles found"
        />

        <Pagination pagination={articles} />
      </div>
    </>
  );
}

ArticleIndex.layout = (page) => <DashboardLayout title="Articles" children={page} />;

export default ArticleIndex;

