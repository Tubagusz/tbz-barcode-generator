<!-- Begin Page Content -->
<div class="container-fluid">
  
  <!-- Page Header -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
      <h1 class="h3 mb-0" style="color: #ffffff; font-weight: 700;">Daily Report</h1>
      <p style="color: #71717a; margin: 0;">Kelola data input harian & tracking pembayaran</p>
    </div>
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addDailyModal">
      <i class="fas fa-plus mr-2"></i>Tambah Data Harian
    </button>
  </div>

  <!-- Flash Messages -->
  <?php if($this->session->flashdata('alert')): ?>
    <?php echo $this->session->flashdata('alert'); ?>
  <?php endif; ?>

  <!-- Summary Cards -->
  <div class="row mb-4">
    <!-- Total Data -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #3b82f6;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase;">Total Data (30 Hari)</div>
              <div style="color: #ffffff; font-size: 2rem; font-weight: 700;"><?php echo $total_count; ?></div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(59, 130, 246, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-calendar-day" style="color: #3b82f6; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Penghasilan -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #f59e0b;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase;">Total Penghasilan</div>
              <div style="color: #f59e0b; font-size: 1.5rem; font-weight: 700;">Rp <?php echo number_format($total_count * 5000, 0, ',', '.'); ?></div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-coins" style="color: #f59e0b; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Sudah Dibayar -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #22c55e;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase;">Sudah Dibayar</div>
              <div style="color: #22c55e; font-size: 1.5rem; font-weight: 700;" id="summaryPaidIncome">Rp <?php echo number_format($total_paid['income'], 0, ',', '.'); ?></div>
              <div style="color: #71717a; font-size: 0.7rem;" id="summaryPaidCount"><?php echo $total_paid['count']; ?> data</div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(34, 197, 94, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-check-circle" style="color: #22c55e; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Belum Dibayar -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #ef4444;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase;">Belum Dibayar</div>
              <div style="color: #ef4444; font-size: 1.5rem; font-weight: 700;" id="summaryUnpaidIncome">Rp <?php echo number_format(($total_count - $total_paid['count']) * 5000, 0, ',', '.'); ?></div>
              <div style="color: #71717a; font-size: 0.7rem;" id="summaryUnpaidCount"><?php echo $total_count - $total_paid['count']; ?> data</div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(239, 68, 68, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-times-circle" style="color: #ef4444; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Daily Data Table -->
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="m-0" style="color: #ffffff; font-weight: 600;">
        <i class="fas fa-table mr-2" style="color: #3b82f6;"></i>Data Harian (30 Hari Terakhir)
      </h6>
      <span style="background: rgba(59, 130, 246, 0.2); color: #60a5fa; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem;">
        <?php echo count($daily_history_data); ?> entries
      </span>
    </div>
    <div class="card-body">
      <?php if(!empty($daily_history_data)): ?>
      <div class="table-responsive">
        <table class="table table-bordered" id="dailyTable">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Tanggal</th>
              <th>Hari</th>
              <th>Tipe</th>
              <th>Jumlah</th>
              <th>Penghasilan</th>
              <th style="width: 80px; text-align: center;">PAID</th>
              <th style="width: 100px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($daily_history_data as $daily): ?>
            <tr>
              <td style="text-align: center; font-weight: 500;"><?php echo $no++; ?></td>
              <td>
                <span style="background: rgba(59, 130, 246, 0.15); color: #60a5fa; padding: 0.25rem 0.5rem; border-radius: 6px;">
                  <?php echo date('d M Y', strtotime($daily->date)); ?>
                </span>
              </td>
              <td style="color: #a1a1aa;"><?php echo date('l', strtotime($daily->date)); ?></td>
              <td>
                <span style="background: <?php echo $daily->product_type == 'ZTE' ? 'rgba(139, 92, 246, 0.15)' : 'rgba(245, 158, 11, 0.15)'; ?>; 
                      color: <?php echo $daily->product_type == 'ZTE' ? '#a78bfa' : '#fbbf24'; ?>; 
                      padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600;">
                  <?php echo $daily->product_type; ?>
                </span>
              </td>
              <td style="font-weight: 600; text-align: center; font-size: 1.1rem;"><?php echo $daily->count; ?></td>
              <td style="color: #22c55e; font-weight: 600;">Rp <?php echo number_format($daily->count * 5000, 0, ',', '.'); ?></td>
              <td style="text-align: center;">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input paid-checkbox" 
                         id="paid_<?php echo $daily->id; ?>" 
                         data-id="<?php echo $daily->id; ?>"
                         data-count="<?php echo $daily->count; ?>"
                         <?php echo (isset($daily->paid) && $daily->paid == 1) ? 'checked' : ''; ?>>
                  <label class="custom-control-label" for="paid_<?php echo $daily->id; ?>" style="cursor: pointer;"></label>
                </div>
              </td>
              <td style="text-align: center;">
                <button type="button" class="btn btn-sm btn-primary edit-daily-btn" 
                        data-toggle="modal" data-target="#editDailyModal"
                        data-id="<?php echo $daily->id; ?>" 
                        data-count="<?php echo $daily->count; ?>"
                        data-date="<?php echo date('d M Y', strtotime($daily->date)); ?>"
                        data-type="<?php echo $daily->product_type; ?>"
                        style="padding: 0.3rem 0.5rem;">
                  <i class="fas fa-edit"></i>
                </button>
                <a href="<?php echo site_url('dailyreport/delete/' . $daily->id); ?>" 
                   class="btn btn-sm btn-danger" 
                   onclick="return confirm('Hapus data ini?');"
                   style="padding: 0.3rem 0.5rem;">
                  <i class="fas fa-trash"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot style="background: rgba(59, 130, 246, 0.1);">
            <tr>
              <td colspan="4" style="text-align: right; font-weight: 700; color: #60a5fa;">TOTAL:</td>
              <td style="text-align: center; font-weight: 700; color: #22c55e; font-size: 1.2rem;"><?php echo $total_count; ?></td>
              <td style="font-weight: 700; color: #22c55e;">Rp <?php echo number_format($total_count * 5000, 0, ',', '.'); ?></td>
              <td colspan="2"></td>
            </tr>
            <tr style="background: rgba(34, 197, 94, 0.15);">
              <td colspan="4" style="text-align: right; font-weight: 700; color: #22c55e;">
                <i class="fas fa-check-circle mr-2"></i>SUDAH DIBAYAR:
              </td>
              <td style="text-align: center; font-weight: 700; color: #22c55e; font-size: 1.2rem;" id="totalPaidCount"><?php echo $total_paid['count']; ?></td>
              <td style="font-weight: 700; color: #22c55e;" id="totalPaidIncome">Rp <?php echo number_format($total_paid['income'], 0, ',', '.'); ?></td>
              <td colspan="2"></td>
            </tr>
            <tr style="background: rgba(239, 68, 68, 0.15);">
              <td colspan="4" style="text-align: right; font-weight: 700; color: #ef4444;">
                <i class="fas fa-times-circle mr-2"></i>BELUM DIBAYAR:
              </td>
              <td style="text-align: center; font-weight: 700; color: #ef4444; font-size: 1.2rem;" id="totalUnpaidCount"><?php echo $total_count - $total_paid['count']; ?></td>
              <td style="font-weight: 700; color: #ef4444;" id="totalUnpaidIncome">Rp <?php echo number_format(($total_count - $total_paid['count']) * 5000, 0, ',', '.'); ?></td>
              <td colspan="2"></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <?php else: ?>
      <div class="text-center py-5">
        <i class="fas fa-calendar-times" style="font-size: 4rem; color: #71717a; margin-bottom: 1rem;"></i>
        <h5 style="color: #a1a1aa;">Belum ada data harian</h5>
        <p style="color: #71717a;">Klik tombol "Tambah Data Harian" untuk mulai input data.</p>
        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addDailyModal">
          <i class="fas fa-plus mr-2"></i>Tambah Data Harian
        </button>
      </div>
      <?php endif; ?>
    </div>
  </div>

</div>
<!-- /.container-fluid -->

<!-- Add Daily Modal -->
<div class="modal fade" id="addDailyModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom: 1px solid rgba(34, 197, 94, 0.2);">
        <h5 class="modal-title" style="color: #ffffff;">
          <i class="fas fa-plus-circle mr-2" style="color: #22c55e;"></i>Tambah Data Harian
        </h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color: #71717a;">×</span>
        </button>
      </div>
      <form action="<?php echo site_url('dailyreport/add'); ?>" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label style="color: #a1a1aa;">Tanggal</label>
            <input type="date" name="date" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
          </div>
          <div class="form-group">
            <label style="color: #a1a1aa;">Tipe Produk</label>
            <select name="product_type" class="form-control" required>
              <option value="ZTE">ZTE</option>
              <option value="HUAWEI">HUAWEI</option>
            </select>
          </div>
          <div class="form-group">
            <label style="color: #a1a1aa;">Jumlah Data</label>
            <input type="number" name="count" id="add_daily_count" class="form-control" min="0" required style="font-size: 1.5rem; text-align: center; font-weight: 700;">
          </div>
          <div style="background: rgba(34, 197, 94, 0.1); border-radius: 8px; padding: 1rem; text-align: center;">
            <small style="color: #71717a;">Penghasilan:</small>
            <div style="color: #22c55e; font-size: 1.5rem; font-weight: 700;">Rp <span id="add_daily_income_preview">0</span></div>
          </div>
        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(34, 197, 94, 0.2);">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">
            <i class="fas fa-plus mr-2"></i>Tambah Data
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Daily Modal -->
<div class="modal fade" id="editDailyModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom: 1px solid rgba(59, 130, 246, 0.2);">
        <h5 class="modal-title" style="color: #ffffff;">
          <i class="fas fa-edit mr-2" style="color: #3b82f6;"></i>Edit Data Harian
        </h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color: #71717a;">×</span>
        </button>
      </div>
      <form action="<?php echo site_url('dailyreport/update'); ?>" method="post">
        <div class="modal-body">
          <input type="hidden" name="daily_id" id="edit_daily_id">
          
          <div style="background: rgba(59, 130, 246, 0.1); border-radius: 12px; padding: 1rem; margin-bottom: 1rem;">
            <div style="color: #60a5fa; font-weight: 600;">
              <span id="editDailyLabel"></span>
            </div>
          </div>
          
          <div class="form-group">
            <label style="color: #a1a1aa;">Jumlah Data</label>
            <input type="number" name="count" id="edit_daily_count" class="form-control" min="0" required style="font-size: 1.5rem; text-align: center; font-weight: 700;">
          </div>
          
          <div style="background: rgba(34, 197, 94, 0.1); border-radius: 8px; padding: 1rem; text-align: center;">
            <small style="color: #71717a;">Penghasilan:</small>
            <div style="color: #22c55e; font-size: 1.5rem; font-weight: 700;">Rp <span id="edit_daily_income_preview">0</span></div>
          </div>
        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(59, 130, 246, 0.2);">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save mr-2"></i>Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Handle edit daily button click
  document.querySelectorAll('.edit-daily-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var id = this.getAttribute('data-id');
      var count = this.getAttribute('data-count');
      var date = this.getAttribute('data-date');
      var type = this.getAttribute('data-type');
      
      document.getElementById('edit_daily_id').value = id;
      document.getElementById('edit_daily_count').value = count;
      document.getElementById('editDailyLabel').textContent = type + ' - ' + date;
      document.getElementById('edit_daily_income_preview').textContent = (count * 5000).toLocaleString('id-ID');
    });
  });
  
  // Update income preview when count changes (edit)
  document.getElementById('edit_daily_count').addEventListener('input', function() {
    var count = parseInt(this.value) || 0;
    document.getElementById('edit_daily_income_preview').textContent = (count * 5000).toLocaleString('id-ID');
  });
  
  // Update income preview when count changes (add)
  document.getElementById('add_daily_count').addEventListener('input', function() {
    var count = parseInt(this.value) || 0;
    document.getElementById('add_daily_income_preview').textContent = (count * 5000).toLocaleString('id-ID');
  });
  
  // Handle PAID checkbox change
  document.querySelectorAll('.paid-checkbox').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
      var id = this.getAttribute('data-id');
      var paid = this.checked ? 1 : 0;
      
      // Send AJAX request to update paid status
      fetch('<?php echo site_url("dailyreport/toggle_paid"); ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + id + '&paid=' + paid
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update table totals
          document.getElementById('totalPaidCount').textContent = data.total_paid_count;
          document.getElementById('totalPaidIncome').textContent = 'Rp ' + data.total_paid_income;
          document.getElementById('totalUnpaidCount').textContent = data.total_unpaid_count;
          document.getElementById('totalUnpaidIncome').textContent = 'Rp ' + data.total_unpaid_income;
          
          // Update summary cards
          document.getElementById('summaryPaidIncome').textContent = 'Rp ' + data.total_paid_income;
          document.getElementById('summaryPaidCount').textContent = data.total_paid_count + ' data';
          document.getElementById('summaryUnpaidIncome').textContent = 'Rp ' + data.total_unpaid_income;
          document.getElementById('summaryUnpaidCount').textContent = data.total_unpaid_count + ' data';
        }
      })
      .catch(error => console.error('Error:', error));
    });
  });
</script>
