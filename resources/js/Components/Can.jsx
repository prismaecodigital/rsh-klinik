import usePermission from '@/Hook/usePermission';

export default function Can({ permission, superadmin = false, fallback = null, children }) {
  const { can, isSuperadmin } = usePermission();
  const allowed = superadmin ? isSuperadmin : can(permission);

  return allowed ? children : fallback;
}
