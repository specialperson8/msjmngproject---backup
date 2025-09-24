<div id="customAlert" class="custom-alert" style="display:none;">
  <span id="customAlertMessage"></span>
  <button type="button" class="close-alert" onclick="hideCustomAlert()">&times;</button>
</div>

<style>
  .custom-alert {
    position: fixed;
    top: 92px;
    right: 32px;
    z-index: 9999;
    max-width: 400px;
    padding: 12px 16px;
    border-radius: 8px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
    opacity: 0;
    transform: translateX(100%);
    transition: all 0.2s ease-out;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    color: #fff;
    background: #222;
  }

  .custom-alert.show {
    opacity: 1;
    transform: translateX(0);
  }

  .custom-alert.success {
    background: #2dce89;
  }

  .custom-alert.danger {
    background: #f5365c;
  }

  .custom-alert.warning {
    background: #fb6340;
  }

  .custom-alert.info {
    background: #11cdef;
  }

  .close-alert {
    background: none;
    border: none;
    font-size: 18px;
    color: #fff;
    cursor: pointer;
    margin-left: auto;
    opacity: 0.8;
    transition: opacity 0.15s;
    padding: 4px;
  }

  .close-alert:hover {
    opacity: 1;
  }
</style>

<script>
  let alertTimeout;

  function showAlert(type, message) {
    const alertBox = document.getElementById('customAlert');
    const alertMsg = document.getElementById('customAlertMessage');
    let typeClass = 'info';
    if (type === 'success') typeClass = 'success';
    else if (type === 'danger' || type === 'error') typeClass = 'danger';
    else if (type === 'warning') typeClass = 'warning';
    alertBox.className = 'custom-alert ' + typeClass + ' show';
    alertMsg.textContent = message;
    alertBox.style.display = 'flex';
    clearTimeout(alertTimeout);
    alertTimeout = setTimeout(hideCustomAlert, 5000);
  }

  function hideCustomAlert() {
    const alertBox = document.getElementById('customAlert');
    alertBox.classList.remove('show');
    clearTimeout(alertTimeout);
    setTimeout(() => {
      alertBox.style.display = 'none';
    }, 250);
  }
</script>
