import React from 'react';
import { Link } from '@inertiajs/react';
import { ClipboardList, FileText, MessagesSquare } from 'lucide-react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import MetricCard from '@/Components/MetricCard';
import Badge from '@/Components/Badge';
import Button from '@/Components/Button';

function Dashboard({ stats, recentArticles }) {
  const rows = recentArticles?.data ?? recentArticles ?? [];

  return (
    <>
      <Breadcrumb title="Dashboard" pageName="Overview" />

      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 xl:grid-cols-3">
        {stats.articles && (
          <MetricCard icon={<FileText />} title="Articles" value={stats.articles.total} change={`${stats.articles.published} published`} />
        )}
        {stats.faqs !== null && <MetricCard icon={<MessagesSquare />} title="FAQs" value={stats.faqs} />}
        {stats.submissions !== null && <MetricCard icon={<ClipboardList />} title="Submissions" value={stats.submissions} />}
      </div>

      {rows.length > 0 && (
        <div className="content-box mt-4 overflow-hidden px-4 pb-3 pt-4 sm:px-6 md:mt-6">
          <div className="mb-4 flex items-center justify-between">
            <h3 className="cms--sub-heading">Recent articles</h3>
            <Button as={Link} href={route('cms.articles.index')} variant="outline" size="sm">
              See all
            </Button>
          </div>

          <div className="max-w-full overflow-x-auto">
            <table className="min-w-full">
              <thead className="border-y border-gray-100 dark:border-gray-800">
                <tr>
                  {['Title', 'Category', 'Status'].map((heading) => (
                    <th key={heading} className="py-3 text-start text-xs font-medium text-gray-500 dark:text-gray-400">
                      {heading}
                    </th>
                  ))}
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                {rows.map((article) => (
                  <tr key={article.id}>
                    <td className="py-3 text-sm font-medium text-gray-800 dark:text-white/90">{article.title.en}</td>
                    <td className="py-3 text-sm text-gray-500 dark:text-gray-400">{article.category ?? '-'}</td>
                    <td className="py-3">
                      <Badge color={article.status === 'published' ? 'success' : 'warning'}>{article.status}</Badge>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}
    </>
  );
}

Dashboard.layout = (page) => <DashboardLayout title="Dashboard" children={page} />;

export default Dashboard;
