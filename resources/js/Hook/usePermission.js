import { usePage } from '@inertiajs/react';

export default function usePermission() {
  const user = usePage().props.auth.user;

  const isSuperadmin = Boolean(user?.is_superadmin);
  const can = (slug) => isSuperadmin || Boolean(user?.permissions?.includes(slug));

  return { can, isSuperadmin };
}
