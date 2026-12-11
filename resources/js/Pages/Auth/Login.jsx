import React from 'react';
import { Head, useForm } from '@inertiajs/react';
import GuestLayout from '@/Layouts/GuestLayout';
import Button from '@/Components/Button';

const inputClass =
  'h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-[3px] focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-gray-500';

function Login({ status }) {
  const { data, setData, post, processing, errors } = useForm({
    username: '',
    password: '',
    remember: false,
  });

  const submit = (event) => {
    event.preventDefault();
    post(route('login'), { onFinish: () => setData('password', '') });
  };

  return (
    <>
      <Head title="Log in" />

      {status && <p className="mb-4 text-sm text-green-600">{status}</p>}

      <form onSubmit={submit} className="flex flex-col gap-5">
        <div>
          <label htmlFor="username" className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Username
          </label>
          <input id="username" className={inputClass} value={data.username} autoComplete="username" autoFocus onChange={(e) => setData('username', e.target.value)} />
          {errors.username && <p className="mt-1.5 text-xs text-red-500">{errors.username}</p>}
        </div>

        <div>
          <label htmlFor="password" className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Password
          </label>
          <input id="password" type="password" className={inputClass} value={data.password} autoComplete="current-password" onChange={(e) => setData('password', e.target.value)} />
          {errors.password && <p className="mt-1.5 text-xs text-red-500">{errors.password}</p>}
        </div>

        <label className="flex items-center gap-2">
          <input type="checkbox" className="size-5 rounded-md border-gray-300 text-brand-500 focus:ring-[3px] focus:ring-brand-500/20" checked={data.remember} onChange={(e) => setData('remember', e.target.checked)} />
          <span className="text-sm font-medium text-gray-700 dark:text-gray-400">Keep me signed in</span>
        </label>

        <Button type="submit" size="lg" disabled={processing} className="w-full">
          Log in
        </Button>
      </form>
    </>
  );
}

Login.layout = (page) => (
  <GuestLayout title="Admin login" description="Sign in to manage the clinic website content." children={page} />
);

export default Login;
