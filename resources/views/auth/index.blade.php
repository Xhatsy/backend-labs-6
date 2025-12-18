<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Keycloak OAuth Tester</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: sans-serif;
            padding: 2rem;
        }
        button {
            margin: 0.5rem;
            padding: 0.5rem 1rem;
            font-size: 1rem;
        }
        pre {
            background: #eee;
            padding: 1rem;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <h1>Keycloak Token Tester</h1>

    <!-- Кнопки для запуску різних OAuth потоків -->
    <button onclick="startAuthorizationCode()">Authorization Code Flow</button>
    <button onclick="startImplicitFlow()">Implicit Flow</button>
    <button onclick="getToken('password')">Password Credentials Flow</button>
    <button onclick="getToken('client_credentials')">Client Credentials Flow</button>

    <h2>Token:</h2>
    <pre id="token">{{ isset($token) ? json_encode($token, JSON_PRETTY_PRINT) : '' }}</pre>

    <script>
        // Функція для запуску Authorization Code Flow
        function startAuthorizationCode() {
            const clientId = "{{ env('KEYCLOAK_CLIENT_ID') }}";
            const redirectUri = "{{ env('KEYCLOAK_REDIRECT_URI') }}";
            const authUrl = "{{ env('KEYCLOAK_BASE_URL') }}/realms/{{ env('KEYCLOAK_REALM') }}/protocol/openid-connect/auth"
                + "?response_type=code"
                + "&client_id=" + clientId
                + "&redirect_uri=" + encodeURIComponent(redirectUri);
            window.location.href = authUrl;
        }

        // Функція для запуску Implicit Flow
        function startImplicitFlow() {
            const clientId = "{{ env('KEYCLOAK_CLIENT_ID') }}";
            const redirectUri = "{{ env('KEYCLOAK_REDIRECT_URI') }}";
            const authUrl = "{{ env('KEYCLOAK_BASE_URL') }}/realms/{{ env('KEYCLOAK_REALM') }}/protocol/openid-connect/auth"
                + "?response_type=token"
                + "&client_id=" + clientId
                + "&redirect_uri=" + encodeURIComponent(redirectUri);
            window.location.href = authUrl;
        }

        // Функція для отримання токену за різними потоками
        async function getToken(flow) {
            const res = await fetch("{{ route('auth.getToken') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ flow })
            });

            const data = await res.json();
            document.getElementById("token").textContent = JSON.stringify(data.token, null, 2);
        }

        // Функція для витягування токену з фрагмента URL (для Implicit Flow)
        function getTokenFromUrl() {
            const hash = window.location.hash.substring(1);  // Витягуємо все після '#'
            const params = new URLSearchParams(hash);
            return params.get('access_token');
        }

        // Коли сторінка завантажується, перевіряємо наявність токену для Implicit Flow
        window.onload = function() {
            const token = getTokenFromUrl();
            if (token) {
                document.getElementById("token").textContent = token;
            }
        };
    </script>
</body>
</html>
