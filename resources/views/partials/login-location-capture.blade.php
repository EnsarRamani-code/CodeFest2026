@php($loginLocationLogId = session('login_location_log_id'))
@if (auth()->check() && auth()->user()->location_tracking_enabled && $loginLocationLogId)
    <script>
        (() => {
            const url = @json(route('account.login-location'));
            const csrf = @json(csrf_token());
            const send = (details) => fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify(details)
            }).catch(() => {});

            if (!navigator.geolocation) {
                send({
                    skip: true
                });
                return;
            }
            navigator.geolocation.getCurrentPosition((position) => {
                send({
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude
                });
            }, () => send({
                skip: true
            }), {
                enableHighAccuracy: false,
                timeout: 8000,
                maximumAge: 300000
            });
        })();
    </script>
@endif
