/**
 * PachaDash — Sistema Global de Alertas y Modales con SweetAlert2
 */
(function () {
  'use strict';

  const PachaSwalBase = () => {
    if (typeof Swal === 'undefined') return null;
    return Swal.mixin({
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm',
        cancelButton: 'pacha-swal-cancel',
        input: 'pacha-swal-input'
      },
      buttonsStyling: false,
      reverseButtons: true
    });
  };

  window.pachaSwalSuccess = function (title, text = '') {
    const sw = PachaSwalBase();
    if (!sw) return alert(title + (text ? '\n' + text : ''));
    return sw.fire({
      icon: 'success',
      title: title,
      html: text ? `<p style="margin:0; color:#4a686b;">${text}</p>` : '',
      confirmButtonText: 'Aceptar'
    });
  };

  window.pachaSwalError = function (title, text = '') {
    const sw = PachaSwalBase();
    if (!sw) return alert(title + (text ? '\n' + text : ''));
    return sw.fire({
      icon: 'error',
      title: title,
      html: text ? `<p style="margin:0; color:#4a686b;">${text}</p>` : '',
      confirmButtonText: 'Entendido'
    });
  };

  window.pachaSwalInfo = function (title, text = '') {
    const sw = PachaSwalBase();
    if (!sw) return alert(title + (text ? '\n' + text : ''));
    return sw.fire({
      icon: 'info',
      title: title,
      html: text ? `<p style="margin:0; color:#4a686b;">${text}</p>` : '',
      confirmButtonText: 'Aceptar'
    });
  };

  window.pachaSwalConfirm = async function (title, text = '', confirmText = 'Sí, continuar', isDanger = false) {
    const sw = PachaSwalBase();
    if (!sw) return confirm(title + (text ? '\n' + text : ''));
    const res = await sw.fire({
      icon: isDanger ? 'warning' : 'question',
      title: title,
      html: text ? `<p style="margin:0; color:#4a686b;">${text}</p>` : '',
      showCancelButton: true,
      confirmButtonText: confirmText,
      cancelButtonText: 'Cancelar',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: isDanger ? 'pacha-swal-danger' : 'pacha-swal-confirm',
        cancelButton: 'pacha-swal-cancel'
      }
    });
    return res.isConfirmed;
  };

  window.pachaSwalToast = function (icon = 'success', title = 'Operación realizada con éxito') {
    if (typeof Swal === 'undefined') return;
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3200,
      timerProgressBar: true,
      customClass: {
        popup: 'pacha-swal-toast-popup'
      },
      didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
      }
    });
    return Toast.fire({ icon, title });
  };
})();
