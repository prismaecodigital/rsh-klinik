import React from 'react';
import clsx from 'clsx';
import { Link } from '@inertiajs/react';

export default function NavLink({ link, icon, text, active = false, show = true }) {
  return (
    <li>
      <Link
        href={link}
        title={show ? undefined : text}
        className={clsx('group menu-item', active ? 'menu-item-active' : 'menu-item-inactive', !show && 'xl:justify-center')}
      >
        <span className={active ? 'menu-item-icon-active' : 'menu-item-icon-inactive'}>{icon}</span>
        {show && <span>{text}</span>}
      </Link>
    </li>
  );
}
