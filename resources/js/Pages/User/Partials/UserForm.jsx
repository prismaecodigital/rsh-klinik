import React from 'react';
import { useForm, usePage } from '@inertiajs/react';
import FieldGroup from '@/Components/Form/FieldGroup';
import TextInput from '@/Components/Form/TextInput';
import Checkbox from '@/Components/Form/Checkbox';
import Switch from '@/Components/Switch';
import { SaveButton } from '@/Components/Button/Buttons';
import { Toast } from '@/Utils/toast';

const inputClass =
  'h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/20 disabled:cursor-default disabled:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:disabled:bg-white/[0.03]';

export default function UserForm({ mode, user, permissionGroups }) {
  const isEdit = mode === 'edit';
  const authUser = usePage().props.auth.user;
  const isSelf = isEdit && user.id === authUser.id;

  const { data, setData, post, put, processing, errors } = useForm({
    username: user?.username ?? '',
    email: user?.email ?? '',
    password: '',
    password_confirmation: '',
    is_active: user?.is_active ?? true,
    is_superadmin: user?.is_superadmin ?? false,
    permissions: user?.permissions ?? [],
  });

  const togglePermission = (id) => {
    setData('permissions', data.permissions.includes(id) ? data.permissions.filter((value) => value !== id) : [...data.permissions, id]);
  };

  const toggleGroup = (group) => {
    const ids = group.permissions.map((item) => item.id);
    const allChecked = ids.every((id) => data.permissions.includes(id));

    setData(
      'permissions',
      allChecked ? data.permissions.filter((id) => !ids.includes(id)) : [...new Set([...data.permissions, ...ids])],
    );
  };

  const submit = (event) => {
    event.preventDefault();
    const options = {
      preserveScroll: true,
      onError: (formErrors) => {
        if (formErrors.error) {
          Toast.error(formErrors.error);
        }
      },
    };

    if (isEdit) {
      put(route('cms.users.update', user.id), options);
    } else {
      post(route('cms.users.store'), options);
    }
  };

  return (
    <form onSubmit={submit} className="flex flex-col gap-6">
      <div className="grid grid-cols-1 gap-5 xl:grid-cols-2">
        <TextInput label="Username" required value={data.username} onChange={(event) => setData('username', event.target.value)} errors={[errors.username]} />
        <TextInput label="Email" required type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} errors={[errors.email]} />
        <TextInput
          label={isEdit ? 'New password (leave empty to keep)' : 'Password'}
          required={!isEdit}
          type="password"
          value={data.password}
          onChange={(event) => setData('password', event.target.value)}
          errors={[errors.password]}
        />
        <TextInput
          label="Confirm password"
          required={!isEdit}
          type="password"
          value={data.password_confirmation}
          onChange={(event) => setData('password_confirmation', event.target.value)}
          errors={[errors.password_confirmation]}
        />
      </div>

      <div className="flex flex-wrap items-center gap-8">
        <FieldGroup label="Active">
          <Switch checked={data.is_active} onChange={(value) => setData('is_active', value)} label="Active account" />
        </FieldGroup>
        <FieldGroup label="Superadmin" errors={[errors.is_superadmin]}>
          <Switch
            checked={data.is_superadmin}
            onChange={(value) => setData('is_superadmin', value)}
            disabled={isSelf}
            label="Superadmin"
          />
          {isSelf && <p className="mt-1 text-xs text-gray-400">You cannot change your own role.</p>}
        </FieldGroup>
      </div>

      {errors.error && <p className="text-xs text-red-500">{errors.error}</p>}

      {!data.is_superadmin && (
        <div>
          <h4 className="mb-3 text-sm font-semibold text-gray-800 dark:text-white/90">Permissions</h4>
          {errors.permissions && <p className="mb-3 text-xs text-red-500">{errors.permissions}</p>}

          <div className="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
            <table className="min-w-full">
              <thead className="border-b border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800/50">
                <tr>
                  <th className="px-4 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Module</th>
                  <th className="px-4 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Permissions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-100 dark:divide-gray-800">
                {permissionGroups.map((group) => {
                  const ids = group.permissions.map((item) => item.id);
                  const checked = ids.every((id) => data.permissions.includes(id));

                  return (
                    <tr key={group.module}>
                      <td className="px-4 py-3 align-top text-sm font-medium text-gray-700 dark:text-gray-300">{group.label}</td>
                      <td className="px-4 py-3">
                        <div className="flex flex-wrap items-center gap-x-6 gap-y-2">
                          <label className="flex cursor-pointer items-center gap-2 text-xs font-semibold uppercase tracking-wide text-brand-500">
                            <input
                              type="checkbox"
                              checked={checked}
                              onChange={() => toggleGroup(group)}
                              className="size-4 rounded border-gray-300 text-brand-500 focus:ring-3 focus:ring-brand-500/20"
                            />
                            All
                          </label>
                          {group.permissions.map((item) => (
                            <Checkbox
                              key={item.id}
                              label={item.label}
                              checked={data.permissions.includes(item.id)}
                              onChange={() => togglePermission(item.id)}
                            />
                          ))}
                        </div>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>
      )}

      <div className="flex justify-end">
        <SaveButton processing={processing} />
      </div>
    </form>
  );
}

