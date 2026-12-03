import Swal from 'sweetalert2';

export const showSuccess = (title, text) =>
  Swal.fire({ icon: 'success', title, text, confirmButtonColor: '#0284c7', timer: 2500, timerProgressBar: true });

export const showError = (title, text) =>
  Swal.fire({ icon: 'error', title, text, confirmButtonColor: '#dc2626' });

export const showConfirm = async (title, text, confirmText = 'Ya, Lanjutkan!') => {
  const res = await Swal.fire({
    title,
    text,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#0284c7',
    cancelButtonColor: '#64748b',
    confirmButtonText: confirmText,
    cancelButtonText: 'Batal',
  });
  return res.isConfirmed;
};