import React, { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { router } from '@inertiajs/react';

const KEY = 'rsh-klinik-cms.sidebar';
const SidebarContext = createContext(null);

export const useSidebar = () => useContext(SidebarContext);

export function SidebarProvider({ children }) {
  const [expanded, setExpanded] = useState(() => localStorage.getItem(KEY) !== 'collapsed');
  const [hovered, setHovered] = useState(false);
  const [mobileOpen, setMobileOpen] = useState(false);

  const toggle = () => {
    if (window.innerWidth < 1280) {
      setMobileOpen((open) => !open);
      return;
    }

    setExpanded((value) => {
      localStorage.setItem(KEY, value ? 'collapsed' : 'expanded');
      return !value;
    });
  };

  useEffect(() => {
    const offNavigate = router.on('navigate', () => setMobileOpen(false));

    const onKey = (event) => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'b') {
        event.preventDefault();
        toggle();
      }
    };

    document.addEventListener('keydown', onKey);

    return () => {
      offNavigate();
      document.removeEventListener('keydown', onKey);
    };
  }, []);

  const value = useMemo(
    () => ({
      expanded,
      mobileOpen,
      setHovered,
      toggle,
      closeMobile: () => setMobileOpen(false),
      showContent: expanded || hovered || mobileOpen,
    }),
    [expanded, hovered, mobileOpen],
  );

  return <SidebarContext.Provider value={value}>{children}</SidebarContext.Provider>;
}
