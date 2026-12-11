import { router } from '@inertiajs/react';

function readQueries() {
  return Object.fromEntries(new URLSearchParams(window.location.search).entries());
}

export default function useIndexFilter() {
  const push = (key, value) => {
    const params = readQueries();
    params.page = 1;

    if (value === null || value === undefined || value === '') {
      delete params[key];
    } else {
      params[key] = value;
    }

    router.get(window.location.pathname, params, {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    });
  };

  return { queries: readQueries(), push };
}

