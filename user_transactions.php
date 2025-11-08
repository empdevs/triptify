<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helper/auth.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user_name = current_user()['name'];
$user_id = current_user()['id'];


// Ambil semua transaksi user
$sql = "SELECT t.*, tours.title
        FROM transactions t 
        JOIN tours ON t.tour_id = tours.id 
        WHERE t.user_id = '$user_id' 
        ORDER BY t.created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Transaksi Saya - Triptify</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; }
    .table-container {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="container py-4">

  <h1 class="mb-4 text-center">Daftar Transaksi Saya</h1>
    <div class="mb-3">
        <button class="btn btn-outline-secondary" onclick="history.back()">
        ← Kembali
        </button>
    </div>
  <div class="table-container">
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
      <table class="table table-striped align-middle text-center">
        <thead class="table-primary">
          <tr>
            <th>No</th>
            <th>Tempat Wisata</th>
            <th>Jumlah Tiket</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Bukti Transfer</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['quantity']) ?></td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
            <td>
              <?php
                $status = $row['status'];
                $badgeClass = match($status) {
                  'pending' => 'bg-secondary',
                  'waiting_approval' => 'bg-warning text-dark',
                  'paid' => 'bg-success',
                  'cancelled' => 'bg-danger',
                  default => 'bg-light text-dark'
                };
              ?>
              <span class="badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
            </td>
            <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
            <td>
              <?php if (!empty($row['evidence'])): ?>
                <a href="uploads/transactions/<?= htmlspecialchars($row['evidence']) ?>" target="_blank" class="btn btn-sm btn-outline-success">Lihat</a>
              <?php else: ?>
                <span class="text-muted">Belum ada</span>
              <?php endif; ?>
            </td>
            <td>
            <?php if ($row['status'] === 'pending'): ?>
                <a href="user_payments.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Bayar</a>
            <?php elseif($row['status'] === "paid"):?>
                 <!-- Tombol buka modal untuk lihat tiket -->
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#ticketModal_<?= $row['id'] ?>">
                Lihat Ticket
                </button>

                <!-- Modal Tiket -->
                <div class="modal fade" id="ticketModal_<?= $row['id'] ?>" tabindex="-1" aria-labelledby="ticketModalLabel_<?= $row['id'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                    <div class="modal-body p-0">
                        <div style="display:flex; flex-wrap:wrap;">
                        <!-- Left: Ticket info -->
                        <div style="flex:1 1 65%; padding:24px; background:#fff; border-right:1px dashed #ccc;">
                            <div style="display:flex; align-items:center; gap:16px;">
                            <div style="width:70px; height:70px; border-radius:8px; background:#0d6efd; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:20px;">
                                TR
                            </div>
                            <div>
                                <h4 style="margin:0; font-size:1.25rem;"><?= htmlspecialchars($row['title']) ?></h4>
                                <div class="text-muted" style="font-size:0.9rem;"><?= date('d M Y H:i', strtotime($row['created_at'])) ?></div>
                            </div>
                            </div>

                            <hr style="margin:18px 0; border:none; border-top:1px dashed #e0e0e0;">

                            <div style="display:flex; gap:24px; flex-wrap:wrap;">
                            <div style="min-width:140px;">
                                <div class="text-muted" style="font-size:0.85rem;">Nama</div>
                                <div style="font-weight:600;"><?= htmlspecialchars($user_name ?? '-') ?></div>
                            </div>

                            <div style="min-width:140px;">
                                <div class="text-muted" style="font-size:0.85rem;">Jumlah</div>
                                <div style="font-weight:600;"><?= htmlspecialchars($row['quantity']) ?></div>
                            </div>

                            <div style="min-width:140px;">
                                <div class="text-muted" style="font-size:0.85rem;">Total</div>
                                <div style="font-weight:600;">Rp <?= number_format($row['total'], 0, ',', '.') ?></div>
                            </div>

                            <div style="min-width:140px;">
                                <div class="text-muted" style="font-size:0.85rem;">Kode Tiket</div>
                                <div style="font-weight:700; letter-spacing:1px;"><?= htmlspecialchars($row['code'] ?: '-') ?></div>
                            </div>
                            </div>

                            <p style="margin-top:18px; font-size:0.9rem; color:#555;">
                            Tunjukkan tiket ini (layar atau cetak) saat melakukan check-in di lokasi. Tiket ini hanya berlaku untuk tanggal yang tertera.
                            </p>

                            <div style="margin-top:12px;">
                            <button class="btn btn-primary" onclick="window.printTicket<?= $row['id'] ?>()">Cetak</button>
                            <a href="tours_detail.php?id=<?= $row['tour_id'] ?>" class="btn btn-outline-secondary ms-2">Detail Wisata</a>
                            </div>
                        </div>

                        <!-- Right: QR code -->
                        <div style="flex:1 1 35%; padding:24px; display:flex; flex-direction:column; align-items:center; justify-content:center; background:#fafafa;">
                            <?php
                            $qr_text = $row['code'] ?: ('TX' . $row['id']);
                            $qr_url = "assets/img/qr_code.png"
                            ?>
                            <img src="<?= $qr_url ?>" alt="QR Code" style="width:200px; height:200px; object-fit:contain; border:8px solid #fff; box-shadow:0 6px 18px rgba(0,0,0,0.08); border-radius:8px;">
                            <div style="margin-top:12px; font-weight:600;"><?= htmlspecialchars($qr_text) ?></div>
                            <div class="text-muted" style="font-size:0.85rem; margin-top:6px;">Scan untuk verifikasi</div>
                        </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Optional: print function per modal (inline script) -->
                <script>
                function printTicket<?= $row['id'] ?>() {
                    const modal = document.getElementById('ticketModal_<?= $row['id'] ?>');
                    const content = modal.querySelector('.modal-body').innerHTML;
                    const w = window.open('', '_blank', 'width=800,height=600');
                    w.document.write('<html><head><title>Tiket</title>');
                    w.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
                    w.document.write('<style>body{font-family:Arial,Helvetica,sans-serif;padding:20px;} .ticket{max-width:700px;margin:auto;}</style>');
                    w.document.write('</head><body>');
                    w.document.write(content);
                    w.document.write('</body></html>');
                    w.document.close();
                    w.focus();
                    setTimeout(()=>{ w.print(); }, 500);
                }
                </script>
            <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-info text-center mb-0">Belum ada transaksi yang dibuat.</div>
    <?php endif; ?>
  </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
