import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import UserForm from './Partials/UserForm';

function UserEdit({ userData, permissionGroups }) {
  const user = userData?.data ?? userData;

  return (
    <>
      <Breadcrumb title="Edit user" pageName={user.username} prevPage={[{ text: 'Users', link: route('cms.users.index') }]} />

      <div className="content-box max-w-4xl">
        <UserForm mode="edit" user={user} permissionGroups={permissionGroups} />
      </div>
    </>
  );
}

UserEdit.layout = (page) => <DashboardLayout title="Edit user" children={page} />;

export default UserEdit;

