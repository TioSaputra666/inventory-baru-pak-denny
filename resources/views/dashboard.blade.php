<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Service</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f7f7f8; color: #1f2933; }
        main { max-width: 980px; margin: 0 auto; padding: 32px 20px; }
        header { display: flex; justify-content: space-between; gap: 16px; align-items: center; margin-bottom: 24px; }
        h1 { font-size: 28px; margin: 0; }
        section { background: #fff; border: 1px solid #d9dee5; border-radius: 8px; padding: 18px; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; border-bottom: 1px solid #e6e9ee; padding: 10px 8px; font-size: 14px; }
        th { color: #4b5563; font-weight: 700; }
        .status { display: inline-block; padding: 3px 8px; border-radius: 999px; background: #edf7ed; color: #166534; font-size: 12px; }
        .low { background: #fff4e5; color: #9a3412; }
        code { background: #eef2f7; padding: 3px 6px; border-radius: 4px; }
    </style>
</head>
<body>
<main>
    <header>
        <div>
            <h1>Inventory Service</h1>
            <p>Laravel + Neon Postgres + Docker Compose + Traefik</p>
        </div>
        <code>/api/items</code>
    </header>

    <section>
        <h2>Barang Terbaru</h2>
        <table>
            <thead>
            <tr>
                <th>SKU</th>
                <th>Nama</th>
                <th>Stok</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->sku }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->stock }} {{ $item->unit }}</td>
                    <td>
                        <span class="status {{ $item->isBelowMinimum() ? 'low' : '' }}">
                            {{ $item->isBelowMinimum() ? 'Minimum' : 'Aman' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data barang.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2>Laporan Terakhir</h2>
        <table>
            <thead>
            <tr>
                <th>Tipe</th>
                <th>Status</th>
                <th>File</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>{{ $report->type }}</td>
                    <td>{{ $report->status }}</td>
                    <td>{{ $report->file_path ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada laporan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
