<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/png" href="{{ asset('/storage' . '/' . @$setup_app->icon) }}">
  <title>
    {{ @$setup_app->appname }} | {{ $title_menu }}
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{ asset('/') }}assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="{{ asset('/') }}assets/css/nucleo-svg.css" rel="stylesheet" />

  <!-- Font Awesome Icons -->
  <link href="{{ asset('/') }}assets/css/fontawesome.css" rel="stylesheet">
  <link href="{{ asset('/') }}assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{ asset('/') }}assets/css/argon-dashboard.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('/') }}assets/summernote/summernote-bs5.css">
  <link rel="stylesheet" href="{{ asset('/') }}assets/summernote/custom-summernote.css" >

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="{{ asset('/') }}assets/css/sweetalert2.min.css">

  <!-- datatables -->
  <link rel="stylesheet" href="{{ asset('/') }}assets/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="{{ asset('/') }}assets/css/buttons.dataTables.min.css">

  {{-- Jquery --}}
  <script src="{{ asset('/') }}assets/js/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="{{ asset('/') }}assets/js/kitfontawesome.js" crossorigin="anonymous"></script>

  {{-- Select2 --}}
  <link rel="stylesheet" href="{{ asset('/') }}assets/css/select2.min.css">
  <script src="{{ asset('/') }}assets/js/select2.min.js" crossorigin="anonymous"></script>

  {{-- Sortable --}}
  <script src="{{ asset('/') }}assets/js/Sortable.min.js" crossorigin="anonymous"></script>

  {{-- Global Alert Styles --}}
  <style>
    /* Global Alert Container */
    #global-alert-container {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 9999;
      pointer-events: none;
      width: 100%;
      max-width: 500px;
    }

    /* Alert Animation */
    .global-alert {
      pointer-events: auto;
      margin-bottom: 10px;
      border: none;
      border-radius: 10px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      backdrop-filter: blur(10px);
      transform: translateY(-100px);
      opacity: 0;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .global-alert.show {
      transform: translateY(0);
      opacity: 1;
    }

    .global-alert.hide {
      transform: translateY(-100px);
      opacity: 0;
    }

    /* Alert Types */
    .global-alert.alert-success {
      background: linear-gradient(135deg, rgba(45, 206, 137, 0.9) 0%, rgba(45, 206, 204, 0.9) 100%);
      color: white;
      border-left: 4px solid #2dce89;
    }

    .global-alert.alert-danger {
      background: linear-gradient(135deg, rgba(245, 54, 92, 0.9) 0%, rgba(245, 96, 54, 0.9) 100%);
      color: white;
      border-left: 4px solid #f5365c;
    }

    .global-alert.alert-warning {
      background: linear-gradient(135deg, rgba(251, 99, 64, 0.9) 0%, rgba(251, 177, 64, 0.9) 100%);
      color: white;
      border-left: 4px solid #fb6340;
    }

    .global-alert.alert-info {
      background: linear-gradient(135deg, rgba(17, 205, 239, 0.9) 0%, rgba(17, 113, 239, 0.9) 100%);
      color: white;
      border-left: 4px solid #11cdef;
    }

    .global-alert .alert-icon {
      font-size: 1.2rem;
      margin-right: 10px;
    }

    .global-alert .btn-close {
      color: rgba(255, 255, 255, 0.8);
      opacity: 0.8;
    }

    .global-alert .btn-close:hover {
      color: white;
      opacity: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
      #global-alert-container {
        left: 10px;
        right: 10px;
        transform: none;
        max-width: none;
        top: 10px;
      }
      
      .global-alert {
        font-size: 14px;
      }
      
      .global-alert .alert-icon {
        font-size: 1rem;
      }
    }
  </style>
</head>

<body class="{{ $class ?? '' }}">
  {{-- Global Alert Container --}}
  <div id="global-alert-container"></div>

  @guest
    @yield('content')
    @include('layouts.footers.auth.footer')
  @endguest

  @auth
    <div class="position-absolute w-100 min-height-300 top-0"
         style="background-image: url('{{ asset('/storage' . '/' . @$setup_app->cover_in) }}'); background-size: cover;">
      <span class="mask bg-gradient-success opacity-4"></span>
    </div>
    @include('layouts.navbars.auth.sidenav')
    <main class="main-content border-radius-lg">
      @yield('content')
      @include('layouts.footers.auth.footer')
    </main>
    {{-- @include('components.fixed-plugin') --}}
  @endauth

  <!--   Core JS Files   -->
  <script src="{{ asset('/') }}assets/summernote/summernote-bs5.js"></script>
  <script src="{{ asset('/') }}assets/js/core/popper.min.js"></script>
  <script src="{{ asset('/') }}assets/js/core/bootstrap.min.js"></script>
  <script src="{{ asset('/') }}assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="{{ asset('/') }}assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <script type="text/javascript">
    // Global Alert Function
    window.showGlobalAlert = function(message, type = 'info', duration = 4000) {
      const container = document.getElementById('global-alert-container');
      
      // Create alert element
      const alertId = 'alert-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9);
      const iconClass = getAlertIcon(type);
      
      const alertHtml = `
        <div class="alert global-alert alert-${type}" id="${alertId}" role="alert">
          <div class="d-flex align-items-center">
            <span class="alert-icon">
              <i class="${iconClass}"></i>
            </span>
            <div class="flex-grow-1">
              <span class="alert-text">
                <strong>${getAlertTitle(type)}</strong> ${message}
              </span>
            </div>
            <button type="button" class="btn-close" onclick="dismissGlobalAlert('${alertId}')" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        </div>
      `;
      
      // Add to container
      container.insertAdjacentHTML('beforeend', alertHtml);
      const alertElement = document.getElementById(alertId);
      
      // Trigger animation
      setTimeout(() => {
        alertElement.classList.add('show');
      }, 100);
      
      // Auto dismiss
      setTimeout(() => {
        dismissGlobalAlert(alertId);
      }, duration);
      
      return alertId;
    };

    window.dismissGlobalAlert = function(alertId) {
      const alertElement = document.getElementById(alertId);
      if (alertElement) {
        alertElement.classList.remove('show');
        alertElement.classList.add('hide');
        setTimeout(() => {
          alertElement.remove();
        }, 400);
      }
    };

    function getAlertIcon(type) {
      switch(type) {
        case 'success': return 'fas fa-check-circle';
        case 'danger': return 'fas fa-exclamation-circle';
        case 'warning': return 'fas fa-exclamation-triangle';
        case 'info': return 'fas fa-info-circle';
        default: return 'fas fa-bell';
      }
    }

    function getAlertTitle(type) {
      switch(type) {
        case 'success': return 'Success!';
        case 'danger': return 'Error!';
        case 'warning': return 'Warning!';
        case 'info': return 'Info!';
        default: return 'Notice!';
      }
    }

    // Global function to update notification counter
    function updateNotificationCounterGlobal() {
      fetch('{{ url("api/notifications/unread-count") }}', {
        method: 'GET',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          const badge = document.getElementById('notification-badge');
          const badgeSub = document.getElementById('notification-badge-sub');
          
          if (data.count > 0) {
            // Show badges with count
            if (badge) {
              badge.textContent = data.count;
              badge.style.display = 'flex';
            }
            if (badgeSub) {
              badgeSub.textContent = data.count;
              badgeSub.style.display = 'flex';
            }
          } else {
            // Hide badges when no unread notifications
            if (badge) badge.style.display = 'none';
            if (badgeSub) badgeSub.style.display = 'none';
          }
        }
      })
      .catch(error => {
        console.error('Error updating notification counter:', error);
      });
    }

    $(document).ready(function() {
      //class readonly
      $('.readonly').attr('readonly', '');
      $('.not').css('background-color', '#ffe9ed');
      
      // Initialize notification counter check
      updateNotificationCounterGlobal();
      
      // Check for notifications every 30 seconds
      setInterval(updateNotificationCounterGlobal, 30000);
      
      //class notspace
      $('.notspace').focusout(function() {
        var currentValue = $(this).val();
        var newValue = currentValue.replace(/\s/g, "");
        $(this).val(newValue);
      });
      //class notspace
      $('.notspace').keyup(function() {
        var currentValue = $(this).val();
        var newValue = currentValue.replace(/\s/g, "");
        $(this).val(newValue);
      });
      //custom select2
      $('.select-multiple').attr('multiple', 'multiple');
      $('.custom-select').select2();
      //default focus input attributes key
      $('input[key="true"]').focus();
      //delete start-end space
      $('input[type="text"]').focusout(function() {
        $(this).val($(this).val().trim());
      })
      //upper value
      $('.upper').keyup(function() {
        $(this).val($(this).val().toUpperCase());
      });
      $('.upper').focusout(function() {
        $(this).val($(this).val().toUpperCase());
      });
      //lower value
      $('.lower').keyup(function() {
        $(this).val($(this).val().toLowerCase());
      });
      $('.lower').focusout(function() {
        $(this).val($(this).val().toLowerCase());
      });
      // function set color row DataTable
      $('.odd').click(function() {
        $('.odd').css('background-color', '');
        $('.even').css('background-color', '');
        $('.exp').css('background-color', '#ffe768');
        $('.stock').css('background-color', '#f93c3c');
        $('.not').css('background-color', '#ffe9ed');
        $(this).css('background-color', '#f9f4ea');
      });
      $('.even').click(function() {
        $('.odd').css('background-color', '');
        $('.even').css('background-color', '');
        $('.exp').css('background-color', '#ffe768');
        $('.stock').css('background-color', '#f93c3c');
        $('.not').css('background-color', '#ffe9ed');
        $(this).css('background-color', '#f9f4ea');
      });
      var table = $('#list_{{ @$dmenu }}').DataTable();
      // Add the click event to all rows on all pages
      table.on('draw', function() {
        $('.odd').click(function() {
          $('.odd').css('background-color', '');
          $('.even').css('background-color', '');
          $('.exp').css('background-color', '#ffe768');
          $('.stock').css('background-color', '#f93c3c');
          $('.not').css('background-color', '#ffe9ed');
          $(this).css('background-color', '#f9f4ea');
        });
        $('.even').click(function() {
          $('.odd').css('background-color', '');
          $('.even').css('background-color', '');
          $('.exp').css('background-color', '#ffe768');
          $('.stock').css('background-color', '#f93c3c');
          $('.not').css('background-color', '#ffe9ed');
          $(this).css('background-color', '#f9f4ea');
        });
      });
      // end function set color row DataTable
      //show password
      $('.showpass').click(function() {
        var clas = $(this).attr('class');
        var inp = $(this).parents('.pass');

        if (clas == 'fas fa-eye showpass') {
          $(this).attr('class', 'fas fa-eye-slash showpass');
          inp.find('input').attr('type', 'text');
          inp.find('input').focus();
        } else {
          $(this).attr('class', 'fas fa-eye showpass');
          inp.find('input').attr('type', 'password');
          inp.find('input').focus();
        }
      });
      // Auto close the alert after 2,5 seconds (2500 milliseconds)
      window.setTimeout(function() {
        $(".alert").alert('close');
      }, 2500);
    })
  </script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="{{ asset('/') }}assets/js/argon-dashboard.js"></script>
  <!-- pdf make -->
  <script src="{{ asset('/') }}assets/js/pdfmake/pdfmake.min.js"></script>
  <script src="{{ asset('/') }}assets/js/pdfmake/vfs_fonts.js"></script>
  <!-- SweetAlert2 -->
  <script src="{{ asset('/') }}assets/js/sweetalert2.all.min.js"></script>
  <!-- Data table baru -->
  <script src="{{ asset('/') }}assets/js/jquery.dataTables.min.js"></script>
  <script src="{{ asset('/') }}assets/js/dataTables.buttons.min.js"></script>
  <script src="{{ asset('/') }}assets/js/buttons.html5.min.js"></script>
  <script src="{{ asset('/') }}assets/js/buttons.print.min.js"></script>
  <script src="{{ asset('/') }}assets/js/jszip.min.js"></script>
  {{-- add js --}}
  @stack('js')
  @stack('addjs')
  {{-- add css --}}
  @stack('css')

  {{-- Notification Badge Real-time Update --}}
  <script>
    // Function to update notification badge
    function updateNotificationBadge() {
      // Only update if not on notifications page (to avoid conflicts)
      if (!window.location.pathname.includes('notifications')) {
        fetch('{{ url("api/unread-notifications-count") }}', {
          method: 'GET',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const badges = document.querySelectorAll('#notification-badge, #notification-badge-sub');
            badges.forEach(badge => {
              if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'flex';
              } else {
                badge.style.display = 'none';
              }
            });
          }
        })
        .catch(error => {
          console.error('Error updating notification badge:', error);
        });
      }
    }

    // Update badge every 30 seconds
    setInterval(updateNotificationBadge, 30000);

    // Hide badge when clicking on notifications link
    document.addEventListener('DOMContentLoaded', function() {
      const notificationLinks = document.querySelectorAll('a[href*="notifications"]');
      notificationLinks.forEach(link => {
        link.addEventListener('click', function() {
          // Hide badges immediately when clicking
          const badges = document.querySelectorAll('#notification-badge, #notification-badge-sub');
          badges.forEach(badge => {
            badge.style.display = 'none';
          });
        });
      });
    });
  </script>
</body>

</html>
