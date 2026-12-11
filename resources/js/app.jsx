import './bootstrap';
import '../css/cms.css';

import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { LoadingProvider } from './Context/LoadingContext';

const appName = import.meta.env.VITE_APP_NAME || 'Klinik RUKUN Medika Sentul';

createInertiaApp({
  title: (title) => `CMS - ${title} | ${appName}`,
  resolve: (name) => resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
  setup({ el, App, props }) {
    const Root = () => {
      const [isLoading, setIsLoading] = useState(false);

      useEffect(() => {
        const offStart = router.on('start', () => setIsLoading(true));
        const offFinish = router.on('finish', () => setIsLoading(false));

        return () => {
          offStart();
          offFinish();
        };
      }, []);

      return (
        <LoadingProvider value={{ loading: isLoading, setLoading: setIsLoading }}>
          <App {...props} />
        </LoadingProvider>
      );
    };

    createRoot(el).render(<Root />);
  },
  progress: false,
});
