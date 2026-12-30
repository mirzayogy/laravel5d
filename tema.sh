#!/usr/bin/env bash
set -e
HEAD=resources/views/layouts/components/head.blade.php
[ -f "$HEAD" ] || { echo "Salah folder. Masuk dulu ke antre-bimbingan."; exit 1; }
mkdir -p public/css

cat > public/css/tema.css << 'EOF'
:root, [data-bs-theme="light"] {
    --bs-body-bg: #EEF5FF;
    --bs-link-color: #176B87;
    --bs-link-color-rgb: 23, 107, 135;
    --bs-link-hover-color-rgb: 23, 107, 135;
}
body, .app-main, .app-wrapper, .login-page { background-color: #EEF5FF !important; }
.app-header { background-color: #B4D4FF !important; }
.app-sidebar { background-color: #176B87 !important; }
.app-sidebar .nav-link, .app-sidebar .brand-text { color: #EEF5FF !important; }
.app-sidebar .nav-link:hover { background-color: #86B6F6 !important; color: #0b3442 !important; }
.card { background-color: #fff; border-color: #B4D4FF; }
.table th { background-color: #B4D4FF; }
.form-control:focus, .form-select:focus { border-color: #86B6F6; box-shadow: 0 0 0 .25rem rgba(134, 182, 246, .4); }
.btn-primary, .btn-success {
    --bs-btn-bg: #176B87;
    --bs-btn-border-color: #176B87;
    --bs-btn-hover-bg: #11546a;
    --bs-btn-hover-border-color: #11546a;
    --bs-btn-active-bg: #11546a;
    --bs-btn-active-border-color: #11546a;
}
.btn-outline-primary, .btn-outline-success {
    --bs-btn-color: #176B87;
    --bs-btn-border-color: #176B87;
    --bs-btn-hover-bg: #176B87;
    --bs-btn-hover-border-color: #176B87;
    --bs-btn-active-bg: #176B87;
}
.text-bg-info { background-color: #B4D4FF !important; color: #0b3442 !important; }
.alert-info { background-color: #B4D4FF; border-color: #86B6F6; color: #0b3442; }
EOF

grep -q "css/tema.css" "$HEAD" || sed -i "s#</head>#    <link rel=\"stylesheet\" href=\"{{ asset('css/tema.css') }}\">\n</head>#" "$HEAD"
grep -q "css/tema.css" "$HEAD" && echo "=== Tema terpasang. Refresh browser (Ctrl+F5). ===" || echo "PERINGATAN: tag </head> tidak ditemukan di $HEAD"
