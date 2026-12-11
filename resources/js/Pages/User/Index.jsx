import React from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import { Pencil } from 'lucide-react';
import Swal from 'sweetalert2';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import Table from '@/Components/Table/Table';
import Pagination from '@/Components/Table/Pagination';
import Badge from '@/Components/Badge';
import SearchInput from '@/Components/SearchInput';
import Select from '@/Components/Form/Select';
import Switch from '@/Components/Switch';
import ConfirmDelete from '@/Components/Notification/ConfirmDelete';
import { CreateButton } from '@/Components/Button/Buttons';
import useIndexFilter from '@/Hook/useIndexFilter';

const statusOptions = [
  { value: 'active', label: 'Active' },
  { value: 'inactive', label: 'Inactive' },
];

function UserIndex({ users, filters = {} }) {
  const { push } = useIndexFilter();
  const authUser = usePage().props.auth.user;
  const rows = users.data ?? users;

  const toggleActive = (user) => {
    const action = user.is_active ? 'deactivate' : 'activate';

    Swal.fire({
      title: `${action.charAt(0).toUpperCase() + action.slice(1)} ${user.username}?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: `Yes, ${action}`,
      confirmButtonColor: '#465fff',
      cancelButtonText: 'Cancel',
    }).then((result) => {
      if (result.isConfirmed) {
        router.patch(route('cms.users.toggle-active', user.id), {}, { preserveScroll: true });
      }
    });
  };

  return (
    <>
      <Breadcrumb title="Users" pageName="List" />

      <div className="content-box">
        <div className="mb-5 flex flex-wrap items-center justify-between gap-3">
          <h3 className="cms--sub-heading">All users</h3>
          <div className="flex flex-wrap items-center gap-3">
            <SearchInput value={filters.search ?? ''} onSearch={(value) => push('search', value)} placeholder="Search username or email..." />
            <Select
              type="clear"
              className="w-36"
              options={statusOptions}
              value={statusOptions.find((option) => option.value === filters.status) ?? null}
              onChange={(option) => push('status', option?.value ?? null)}
            />
            <CreateButton link={route('cms.users.create')} text="New user" />
          </div>
        </div>

        <Table
          columns={[
            {
              label: 'User',
              render: (user) => (
                <div className="flex items-center gap-3">
                  <span className="flex size-10 items-center justify-center rounded-lg bg-brand-50 text-xs font-semibold uppercase text-brand-500 dark:bg-brand-500/15">
                    {user.username.slice(0, 2)}
                  </span>
                  <div>
                    <p className="font-medium text-gray-800 dark:text-white/90">{user.username}</p>
                    <p className="text-xs text-gray-500 dark:text-gray-400">{user.email}</p>
                  </div>
                </div>
              ),
            },
            {
              label: 'Role',
              render: (user) => <Badge color={user.is_superadmin ? 'primary' : 'gray'}>{user.is_superadmin ? 'Superadmin' : 'Staff'}</Badge>,
            },
            { label: 'Permissions', render: (user) => (user.is_superadmin ? 'All' : user.permissions_count) },
            {
              label: 'Active',
              render: (user) => (
                <Switch
                  checked={user.is_active}
                  onChange={() => toggleActive(user)}
                  disabled={user.id === authUser.id}
                  label={`${user.username} active status`}
                />
              ),
            },
            {
              label: '',
              className: 'w-24',
              render: (user) => (
                <div className="flex items-center justify-end gap-2">
                  <Link
                    href={route('cms.users.edit', user.id)}
                    title="Edit"
                    aria-label="Edit"
                    className="inline-flex size-9 items-center justify-center rounded-lg border border-gray-300 bg-white text-gray-600 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700/50"
                  >
                    <Pencil className="size-4" />
                  </Link>
                  {user.id !== authUser.id && <ConfirmDelete href={route('cms.users.destroy', user.id)} item={`user "${user.username}"`} />}
                </div>
              ),
            },
          ]}
          rows={rows}
          emptyText="No users found"
        />

        <Pagination pagination={users} />
      </div>
    </>
  );
}

UserIndex.layout = (page) => <DashboardLayout title="Users" children={page} />;

export default UserIndex;

