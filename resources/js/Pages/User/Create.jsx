import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import UserForm from './Partials/UserForm';

function UserCreate({ permissionGroups }) {
  return (
    <>
      <Breadcrumb title="Create user" pageName="Create" prevPage={[{ text: 'Users', link: route('cms.users.index') }]} />

      <div className="content-box max-w-4xl">
        <UserForm mode="create" user={null} permissionGroups={permissionGroups} />
      </div>
    </>
  );
}

UserCreate.layout = (page) => <DashboardLayout title="Create user" children={page} />;

export default UserCreate;

