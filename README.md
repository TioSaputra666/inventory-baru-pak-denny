# Inventory Laravel

Aplikasi inventory berbasis Laravel, PostgreSQL Neon, Docker Compose, dan Traefik.

## Service

- `pencatatan`: HTTP API untuk item, stok masuk/keluar, dan permintaan laporan.
- `cetak-laporan`: worker queue `reports` untuk membuat laporan CSV.
- `notif-komunikasi`: worker queue `notifications` untuk mencatat notifikasi dan mengirim webhook opsional.

## Menjalankan

1. Salin `.env.example` menjadi `.env`.
2. Isi `DATABASE_URL` dari Neon, contoh:

   ```env
   DATABASE_URL=postgresql://USER:PASSWORD@HOST.neon.tech/DBNAME?sslmode=require
   DB_SSLMODE=require
   APP_KEY=base64:isi-dengan-key-laravel-untuk-production
   ```

3. Build dan jalankan:

   ```bash
   docker compose up --build
   ```

4. Buka `http://inventory.localhost`.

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
