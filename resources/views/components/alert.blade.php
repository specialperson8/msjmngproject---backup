@if (Session::has('message'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showGlobalAlert('{{ Session::get('message') }}', '{{ Session::get('class') }}', 5000);
        });
    </script>
@endif
