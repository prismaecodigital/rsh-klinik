import React from 'react';
import { usePage } from '@inertiajs/react';
import { ClipboardList, LayoutDashboard, MessagesSquare, MoreHorizontal, Newspaper, Tags, Users } from 'lucide-react';
import NavLink from './NavLink';
import usePermission from '@/Hook/usePermission';

const items = [
  { text: 'Dashboard', name: 'dashboard', route: 'cms.dashboard', icon: LayoutDashboard, permission: 'dashboard.view', segment: null },
  { text: 'Article', name: 'article', route: 'cms.articles.index', icon: Newspaper, permission: 'articles.view', segment: 'articles' },
  { text: 'Category & Tags', name: 'category', route: 'cms.categories.index', icon: Tags, permission: 'categories.view', segment: 'categories' },
  { text: 'FAQ', name: 'faq', route: 'cms.faqs.index', params: { category: 'all' }, icon: MessagesSquare, permission: 'faqs.view', segment: 'faqs' },
  { text: 'Submissions', name: 'submission', route: 'cms.submissions.index', icon: ClipboardList, permission: 'submissions.view', segment: 'submissions' },
  { text: 'Users', name: 'user', route: 'cms.users.index', icon: Users, superadminOnly: true, segment: 'users' },
];

const groups = [
  { label: 'Menu', names: ['dashboard', 'article', 'category', 'faq', 'submission'] },
  { label: 'Admin', names: ['user'] },
];

export default function NavMenu({ show = true }) {
  const { url } = usePage();
  const { can, isSuperadmin } = usePermission();
  const parts = url.split('?')[0].split('/');

  const visible = items.filter((item) => (item.superadminOnly ? isSuperadmin : can(item.permission)));

  return (
    <nav className="mb-6">
      <div className="flex flex-col gap-4">
        {groups.map((group) => {
          const entries = visible.filter((item) => group.names.includes(item.name));

          if (entries.length === 0) {
            return null;
          }

          return (
            <div key={group.label}>
              <h2 className={`mb-4 flex text-xs uppercase leading-5 text-gray-400 ${show ? 'justify-start' : 'xl:justify-center'}`}>
                {show ? group.label : <MoreHorizontal className="size-5" />}
              </h2>

              <ul className="flex flex-col gap-1">
                {entries.map(({ text, name, route: routeName, params, icon: Icon, segment }) => (
                  <NavLink
                    key={name}
                    link={route(routeName, params)}
                    icon={<Icon className="size-6" />}
                    text={text}
                    show={show}
                    active={segment === null ? parts.length === 2 && parts[1] === 'cms' : parts[2] === segment}
                  />
                ))}
              </ul>
            </div>
          );
        })}
      </div>
    </nav>
  );
}
