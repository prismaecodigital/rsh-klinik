import React, { useEffect } from 'react';
import clsx from 'clsx';
import { Head, usePage } from '@inertiajs/react';
import Header from '@/Components/Header/Header';
import Sidebar from '@/Components/Sidebar/Sidebar';
import LoaderScreen from '@/Components/Loader/LoaderScreen';
import { ToastContent, ToastWrapper } from '@/Components/Notification/Toast';
import { useLoading } from '@/Context/LoadingContext';
import { SidebarProvider, useSidebar } from '@/Context/SidebarContext';

function Shell({ title, children }) {
  const { loading } = useLoading();
  const { flash } = usePage().props;
  const { expanded } = useSidebar();

  useEffect(() => {
    if (flash['toast-success']) ToastContent.success(flash['toast-success']);
    if (flash['toast-error']) ToastContent.error(flash['toast-error']);
  }, [flash]);

  return (
    <div className="min-h-screen bg-gray-50 font-outfit dark:bg-gray-900">
      <Head title={title} />
      <ToastWrapper />
      {loading && <LoaderScreen />}

      <Sidebar />

      <div className={clsx('min-w-0 transition-[margin] duration-300 ease-in-out', expanded ? 'xl:ml-[290px]' : 'xl:ml-[90px]')}>
        <Header />
        <main className="mx-auto w-full max-w-screen-2xl p-4 md:p-6">{children}</main>
      </div>
    </div>
  );
}

export default function DashboardLayout({ title, children }) {
  return (
    <SidebarProvider>
      <Shell title={title}>{children}</Shell>
    </SidebarProvider>
  );
}
