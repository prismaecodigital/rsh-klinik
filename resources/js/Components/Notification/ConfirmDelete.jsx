import React from 'react';
import { router } from '@inertiajs/react';
import Swal from 'sweetalert2';
import { DeleteIconButton } from '@/Components/Button/Buttons';

export function confirmDelete({ href, item = 'this item', method = 'delete' }) {
  Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete ${item}. This cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete it',
    confirmButtonColor: '#ef4444',
    cancelButtonText: 'Cancel',
  }).then((result) => {
    if (result.isConfirmed) {
      router[method](href, { preserveScroll: true });
    }
  });
}

export default function ConfirmDelete({ href, item = 'this item', title = 'Delete' }) {
  return <DeleteIconButton title={title} onClick={() => confirmDelete({ href, item })} />;
}

