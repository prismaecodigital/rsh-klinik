import { toast } from 'react-toastify';

const config = {
  theme: 'light',
  position: 'top-right',
  autoClose: 5000,
  draggable: true,
  closeOnClick: true,
  pauseOnHover: false,
};

export const Toast = {
  success: (message) => toast.success(message, config),
  error: (message) => toast.error(message, config),
};

