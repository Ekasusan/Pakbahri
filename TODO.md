# TODO

- [ ] Update `routes/web.php`:
  - [ ] Protect admin routes (`/dashboard`, resource `lansia`, `pengguna`, `role`, `website`) using middleware `EnsureUserRole:admin`.
  - [ ] Protect petugas resource routes if needed (keep `dashboard.petugas` for petugas).
- [x] Run quick verification:
  - [ ] `php artisan route:list` check applied middleware.
  - [ ] Run/execute tests if available.


