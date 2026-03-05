<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>body{font-family:'Inter',sans-serif;background:#f0f4f8;min-height:100vh;display:flex;align-items:center;justify-content:center}</style>
</head>
<body>
<div class="text-center p-4">
    <i class="bi bi-shield-x text-danger" style="font-size:5rem"></i>
    <h1 class="display-4 fw-bold mt-3">403</h1>
    <p class="lead text-muted">Anda tidak memiliki izin mengakses halaman ini.</p>
    <a href="{{ url('/') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i>Kembali ke Dashboard</a>
</div>
</body></html>