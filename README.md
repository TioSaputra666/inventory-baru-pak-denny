# Inventory Laravel

Aplikasi inventory berbasis Laravel, PostgreSQL, Docker Compose, dan Traefik.

## Service

- `pencatatan`: HTTP API untuk item, stok masuk/keluar, dan permintaan laporan.
- `cetak-laporan`: worker queue `reports` untuk membuat laporan CSV.
- `notif-komunikasi`: worker queue `notifications` untuk mencatat notifikasi dan mengirim webhook opsional.

## Menjalankan

1. Salin `.env.example` menjadi `.env`.
2. Build dan jalankan:

   ```bash
   docker compose up --build
   ```

3. Buka:

   - Aplikasi inventory via Traefik: `http://localhost`
   - Aplikasi inventory langsung: `http://localhost:8000`
   - Dashboard Traefik: `http://localhost:8080`

Secara default Compose menjalankan PostgreSQL lokal di service `database`, sehingga aplikasi bisa langsung dipakai. Jika ingin memakai Neon, ganti `DATABASE_URL` dan `DB_SSLMODE` di `.env`, contoh:

```env
DATABASE_URL=postgresql://USER:PASSWORD@HOST.neon.tech/DBNAME?sslmode=require
DB_SSLMODE=require
```

Untuk mengganti `APP_KEY` default development, jalankan:

```bash
docker compose run --rm pencatatan php artisan key:generate
```

## Endpoint Utama

- `GET /api/items`
- `POST /api/items`
- `GET /api/items/{item}`
- `PUT /api/items/{item}`
- `DELETE /api/items/{item}`
- `POST /api/items/{item}/movements`
- `POST /api/reports`
- `GET /api/reports/{report}`
- `GET /api/messages`

Contoh stok masuk:

```json
{
  "type": "in",
  "quantity": 10,
  "note": "Pembelian awal"
}
```
