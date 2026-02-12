Subject: Barang Baru Ditambahkan

<!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="margin:0; padding:0; background-color:#f2f4f6; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center" style="padding:30px 0;">

```
        <table width="520" cellpadding="0" cellspacing="0"
               style="background:#ffffff; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); overflow:hidden;">

            <!-- HEADER -->
            <tr>
                <td style="background:#2f80ed; padding:16px; text-align:center;">
                    <h3 style="margin:0; color:#ffffff; font-size:20px;">
                        Data Barang Baru
                    </h3>
                </td>
            </tr>

            <!-- CONTENT -->
            <tr>
                <td style="padding:24px; color:#333333; font-size:14px;">

                    <p style="margin:0 0 10px;">
                    <strong>Kategori Barang:</strong> {{ $barang->kategori->NamaKategori ?? '-' }}
                    </p>

                    <p style="margin:0 0 10px;">
                        <strong>Nama Barang:</strong> {{ $barang->NamaBarang }}
                    </p>

                    <p style="margin:0 0 10px;">
                        <strong>Stok:</strong> {{ $barang->Stok }}
                    </p>

                    <p style="margin:0 0 16px;">
                        <strong>Harga:</strong> Rp {{ number_format($barang->Harga) }}
                    </p>

                    <hr style="border:none; border-top:1px solid #e0e0e0; margin:16px 0;">

                    <p style="margin:0; color:#27ae60; font-weight:bold;">
                        Data berhasil disimpan ke sistem.
                    </p>

                </td>
            </tr>

            <!-- FOOTER -->
            <tr>
                <td style="background:#f9fafb; padding:12px; text-align:center; font-size:12px; color:#777;">
                    Sistem Inventory • Notifikasi Otomatis
                </td>
            </tr>

        </table>

    </td>
</tr>
```

</table>

</body>
</html>
