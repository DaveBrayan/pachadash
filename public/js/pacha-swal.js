/**
 * PachaDash — Sistema Global de Alertas y Modales con SweetAlert2
 * Tema Blanco Limpio con Acentos Verde/Turquesa Pachabol
 */
(function () {
  'use strict';

  const PachaSwalBase = () => {
    if (typeof Swal === 'undefined') return null;
    return Swal.mixin({
      background: '#ffffff',
      color: '#0f172a',
      backdrop: 'rgba(3, 32, 36, 0.45)',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: 'pacha-swal-confirm',
        cancelButton: 'pacha-swal-cancel',
        input: 'pacha-swal-input',
        actions: 'pacha-swal-actions'
      },
      buttonsStyling: false,
      reverseButtons: true
    });
  };

  /**
   * Modal de Éxito con fondo blanco y acento verde/turquesa
   */
  window.pachaSwalSuccess = function (title, htmlOrText = '', options = {}) {
    const sw = PachaSwalBase();
    if (!sw) return alert(title + (htmlOrText ? '\n' + htmlOrText.replace(/<[^>]*>/g, '') : ''));
    
    return sw.fire({
      icon: 'success',
      title: title,
      html: htmlOrText ? `<div class="pacha-swal-body-text">${htmlOrText}</div>` : '',
      confirmButtonText: options.confirmText || 'Aceptar',
      timer: options.timer || (options.autoClose ? 3800 : null),
      timerProgressBar: Boolean(options.timer || options.autoClose),
      showCloseButton: true,
      ...options
    });
  };

  /**
   * Modal de Error
   */
  window.pachaSwalError = function (title, htmlOrText = '', options = {}) {
    const sw = PachaSwalBase();
    if (!sw) return alert(title + (htmlOrText ? '\n' + htmlOrText.replace(/<[^>]*>/g, '') : ''));
    
    return sw.fire({
      icon: 'error',
      title: title,
      html: htmlOrText ? `<div class="pacha-swal-body-text">${htmlOrText}</div>` : '',
      confirmButtonText: options.confirmText || 'Entendido',
      showCloseButton: true,
      ...options
    });
  };

  /**
   * Modal Informativo
   */
  window.pachaSwalInfo = function (title, htmlOrText = '', options = {}) {
    const sw = PachaSwalBase();
    if (!sw) return alert(title + (htmlOrText ? '\n' + htmlOrText.replace(/<[^>]*>/g, '') : ''));
    
    return sw.fire({
      icon: 'info',
      title: title,
      html: htmlOrText ? `<div class="pacha-swal-body-text">${htmlOrText}</div>` : '',
      confirmButtonText: options.confirmText || 'Entendido',
      showCloseButton: true,
      ...options
    });
  };

  /**
   * Estado de Carga / Guardando en proceso
   */
  window.pachaSwalLoading = function (title = 'Guardando cambios...', text = 'Sincronizando con base de datos MySQL y PachaLab') {
    const sw = PachaSwalBase();
    if (!sw) return;
    
    return sw.fire({
      title: title,
      html: `<div style="font-size:13.5px; color:#475569; margin-top:8px;">${text}</div>`,
      allowOutsideClick: false,
      allowEscapeKey: false,
      showConfirmButton: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });
  };

  /**
   * Cerrar cualquier modal o loading abierto
   */
  window.pachaSwalClose = function () {
    if (typeof Swal !== 'undefined') {
      Swal.close();
    }
  };

  /**
   * Modal de Confirmación
   */
  window.pachaSwalConfirm = async function (title, htmlOrText = '', confirmText = 'Sí, continuar', isDanger = false) {
    const sw = PachaSwalBase();
    if (!sw) return confirm(title + (htmlOrText ? '\n' + htmlOrText.replace(/<[^>]*>/g, '') : ''));
    
    const res = await sw.fire({
      icon: isDanger ? 'warning' : 'question',
      title: title,
      html: htmlOrText ? `<div class="pacha-swal-body-text">${htmlOrText}</div>` : '',
      showCancelButton: true,
      confirmButtonText: confirmText,
      cancelButtonText: 'Cancelar',
      customClass: {
        popup: 'pacha-swal-popup',
        title: 'pacha-swal-title',
        htmlContainer: 'pacha-swal-html',
        confirmButton: isDanger ? 'pacha-swal-danger' : 'pacha-swal-confirm',
        cancelButton: 'pacha-swal-cancel',
        actions: 'pacha-swal-actions'
      }
    });
    return res.isConfirmed;
  };

  /**
   * Toast Flotante Fondo Blanco con borde verde
   */
  window.pachaSwalToast = function (icon = 'success', title = 'Operación realizada con éxito') {
    if (typeof Swal === 'undefined') return;

    try {
      document.body.classList.remove('swal2-shown', 'swal2-height-auto');
      document.documentElement.classList.remove('swal2-shown', 'swal2-height-auto');
      document.querySelectorAll('.swal2-container:not(.swal2-top-end)').forEach(el => el.remove());
    } catch (e) {}

    const Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      backdrop: false,
      showConfirmButton: false,
      timer: 3600,
      timerProgressBar: true,
      background: '#ffffff',
      color: '#0f172a',
      customClass: {
        popup: 'pacha-swal-toast-popup',
        title: 'pacha-swal-toast-title',
        timerProgressBar: 'pacha-swal-progress-bar'
      },
      didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
      }
    });
    return Toast.fire({ icon, title });
  };
})();
