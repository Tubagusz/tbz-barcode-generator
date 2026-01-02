<!-- Begin Page Content -->
<div class="container-fluid">
  
  <!-- Page Header -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
      <h1 class="h3 mb-0" style="color: #ffffff; font-weight: 700;">Dashboard</h1>
      <p style="color: #71717a; margin: 0;">Overview of your product inventory & income</p>
    </div>
  </div>

  <!-- Flash Messages -->
  <?php if($this->session->flashdata('alert')): ?>
    <?php echo $this->session->flashdata('alert'); ?>
  <?php endif; ?>

  <!-- Stats Cards Row 1: Products -->
  <div class="row mb-4">
    <!-- ZTE Active -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #8b5cf6;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">ZTE Active</div>
              <div style="color: #ffffff; font-size: 2rem; font-weight: 700;"><?php echo $zte_active; ?></div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(139, 92, 246, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-microchip" style="color: #8b5cf6; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Huawei Active -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #f59e0b;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Huawei Active</div>
              <div style="color: #ffffff; font-size: 2rem; font-weight: 700;"><?php echo $huawei_active; ?></div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-server" style="color: #f59e0b; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Penghasilan Bulan Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #22c55e;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Penghasilan Bulan Ini</div>
              <div style="color: #22c55e; font-size: 1.5rem; font-weight: 700;">Rp <?php echo number_format($monthly_income['total_income'], 0, ',', '.'); ?></div>
              <div style="color: #71717a; font-size: 0.7rem;"><?php echo $monthly_income['total_count']; ?> data × Rp 5.000</div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(34, 197, 94, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-money-bill-wave" style="color: #22c55e; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
        <div class="card-footer" style="background: rgba(34, 197, 94, 0.1); border-top: 1px solid rgba(34, 197, 94, 0.2); padding: 0.5rem 1rem;">
          <small style="color: #22c55e;"><i class="fas fa-sync-alt mr-1"></i>Reset tanggal 1 (<?php echo $monthly_income['month_name']; ?>)</small>
        </div>
      </div>
    </div>

    <!-- Total Penghasilan -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #f59e0b;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Total Penghasilan</div>
              <div style="color: #f59e0b; font-size: 1.5rem; font-weight: 700;">Rp <?php echo number_format($total_income['total_income'], 0, ',', '.'); ?></div>
              <div style="color: #71717a; font-size: 0.7rem;"><?php echo $total_income['total_count']; ?> data tercatat</div>
            </div>
            <div style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-coins" style="color: #f59e0b; font-size: 1.25rem;"></i>
            </div>
          </div>
        </div>
        <div class="card-footer" style="background: rgba(245, 158, 11, 0.1); border-top: 1px solid rgba(245, 158, 11, 0.2); padding: 0.5rem 1rem;">
          <small style="color: #f59e0b;"><i class="fas fa-chart-line mr-1"></i>Akumulasi dari semua bulan</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats Cards Row 2: Payment Status -->
  <div class="row mb-4">
    <!-- Sudah Dibayar -->
    <div class="col-xl-6 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #22c55e;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Sudah Dibayar (30 Hari)</div>
              <div style="color: #22c55e; font-size: 2rem; font-weight: 700;">Rp <?php echo number_format($total_paid['income'], 0, ',', '.'); ?></div>
              <div style="color: #71717a; font-size: 0.8rem;"><?php echo $total_paid['count']; ?> data sudah dibayar</div>
            </div>
            <div style="width: 60px; height: 60px; background: rgba(34, 197, 94, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-check-circle" style="color: #22c55e; font-size: 1.5rem;"></i>
            </div>
          </div>
        </div>
        <div class="card-footer" style="background: rgba(34, 197, 94, 0.1); border-top: 1px solid rgba(34, 197, 94, 0.2); padding: 0.5rem 1rem;">
          <a href="<?php echo site_url('dailyreport'); ?>" style="color: #22c55e; text-decoration: none;">
            <small><i class="fas fa-arrow-right mr-1"></i>Kelola di Daily Report</small>
          </a>
        </div>
      </div>
    </div>

    <!-- Belum Dibayar -->
    <?php 
      $total_daily_count = 0;
      foreach($daily_history_data as $d) { $total_daily_count += $d->count; }
      $unpaid_count = $total_daily_count - $total_paid['count'];
      $unpaid_income = $unpaid_count * 5000;
    ?>
    <div class="col-xl-6 col-md-6 mb-4">
      <div class="card h-100" style="border-left: 4px solid #ef4444;">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div style="color: #71717a; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em;">Belum Dibayar (30 Hari)</div>
              <div style="color: #ef4444; font-size: 2rem; font-weight: 700;">Rp <?php echo number_format($unpaid_income, 0, ',', '.'); ?></div>
              <div style="color: #71717a; font-size: 0.8rem;"><?php echo $unpaid_count; ?> data belum dibayar</div>
            </div>
            <div style="width: 60px; height: 60px; background: rgba(239, 68, 68, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-times-circle" style="color: #ef4444; font-size: 1.5rem;"></i>
            </div>
          </div>
        </div>
        <div class="card-footer" style="background: rgba(239, 68, 68, 0.1); border-top: 1px solid rgba(239, 68, 68, 0.2); padding: 0.5rem 1rem;">
          <a href="<?php echo site_url('dailyreport'); ?>" style="color: #ef4444; text-decoration: none;">
            <small><i class="fas fa-arrow-right mr-1"></i>Kelola di Daily Report</small>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart and Quick Actions Row -->
  <div class="row">
    <!-- Monthly Chart -->
    <div class="col-xl-8 col-lg-7">
      <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h6 class="m-0" style="color: #ffffff; font-weight: 600;">
            <i class="fas fa-chart-line mr-2" style="color: #8b5cf6;"></i>Monthly Product Entries
          </h6>
          <span style="background: rgba(139, 92, 246, 0.2); color: #a78bfa; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem;">
            Last 6 Months
          </span>
        </div>
        <div class="card-body">
          <canvas id="monthlyChart" height="100"></canvas>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-xl-4 col-lg-5">
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="m-0" style="color: #ffffff; font-weight: 600;">
            <i class="fas fa-bolt mr-2" style="color: #f59e0b;"></i>Quick Actions
          </h6>
        </div>
        <div class="card-body">
          <a href="<?php echo site_url('dailyreport'); ?>" class="btn btn-block mb-3" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; border: none; padding: 1rem; text-align: left;">
            <i class="fas fa-calendar-check mr-3"></i>
            <span>Daily Report</span>
            <span class="float-right"><i class="fas fa-chevron-right ml-2"></i></span>
          </a>
          <a href="<?php echo site_url('apps'); ?>" class="btn btn-block mb-3" style="background: linear-gradient(135deg, #8b5cf6, #a855f7); color: white; border: none; padding: 1rem; text-align: left;">
            <i class="fas fa-microchip mr-3"></i>
            <span>Manage ZTE Products</span>
            <span class="float-right"><?php echo $zte_active; ?> <i class="fas fa-chevron-right ml-2"></i></span>
          </a>
          <a href="<?php echo site_url('huawei'); ?>" class="btn btn-block mb-3" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; padding: 1rem; text-align: left;">
            <i class="fas fa-server mr-3"></i>
            <span>Manage Huawei Products</span>
            <span class="float-right"><?php echo $huawei_active; ?> <i class="fas fa-chevron-right ml-2"></i></span>
          </a>
          <a href="<?php echo site_url('apps/formatter'); ?>" class="btn btn-block mb-3" style="background: var(--bg-card-hover); color: #a1a1aa; border: 1px solid var(--border-color); padding: 1rem; text-align: left;">
            <i class="fas fa-magic mr-3"></i>
            <span>ZTE Formatter</span>
            <span class="float-right"><i class="fas fa-chevron-right"></i></span>
          </a>
          <a href="<?php echo site_url('huawei/formatter'); ?>" class="btn btn-block" style="background: var(--bg-card-hover); color: #a1a1aa; border: 1px solid var(--border-color); padding: 1rem; text-align: left;">
            <i class="fas fa-magic mr-3"></i>
            <span>Huawei Formatter</span>
            <span class="float-right"><i class="fas fa-chevron-right"></i></span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Monthly History Table -->
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="m-0" style="color: #ffffff; font-weight: 600;">
        <i class="fas fa-history mr-2" style="color: #22c55e;"></i>Monthly History (Persisted) - Penghasilan
      </h6>
      <span style="background: rgba(139, 92, 246, 0.2); color: #a78bfa; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem;">
        <?php echo count($history_data); ?> entries
      </span>
    </div>
    <div class="card-body">
      <?php if(!empty($history_data)): ?>
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Bulan</th>
              <th>Tipe Produk</th>
              <th>Jumlah Data</th>
              <th>Penghasilan</th>
              <th style="width: 120px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach($history_data as $history): ?>
            <tr>
              <td style="text-align: center; font-weight: 500;"><?php echo $no++; ?></td>
              <td>
                <span style="background: rgba(139, 92, 246, 0.15); color: #a78bfa; padding: 0.25rem 0.5rem; border-radius: 6px;">
                  <?php echo date('F Y', strtotime($history->year_month . '-01')); ?>
                </span>
              </td>
              <td>
                <span style="background: <?php echo $history->product_type == 'ZTE' ? 'rgba(139, 92, 246, 0.15)' : 'rgba(245, 158, 11, 0.15)'; ?>; 
                      color: <?php echo $history->product_type == 'ZTE' ? '#a78bfa' : '#fbbf24'; ?>; 
                      padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600;">
                  <?php echo $history->product_type; ?>
                </span>
              </td>
              <td style="font-weight: 600; text-align: center; font-size: 1.1rem;"><?php echo $history->count; ?></td>
              <td style="color: #22c55e; font-weight: 600;">Rp <?php echo number_format($history->count * 5000, 0, ',', '.'); ?></td>
              <td style="text-align: center;">
                <button type="button" class="btn btn-sm btn-primary edit-history-btn" 
                        data-toggle="modal" data-target="#editHistoryModal"
                        data-id="<?php echo $history->id; ?>" 
                        data-count="<?php echo $history->count; ?>"
                        data-month="<?php echo date('F Y', strtotime($history->year_month . '-01')); ?>"
                        data-type="<?php echo $history->product_type; ?>"
                        style="padding: 0.4rem 0.6rem;">
                  <i class="fas fa-edit mr-1"></i> Edit
                </button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot style="background: rgba(245, 158, 11, 0.1);">
            <tr>
              <td colspan="3" style="text-align: right; font-weight: 700; color: #f59e0b;">TOTAL PENGHASILAN:</td>
              <td style="text-align: center; font-weight: 700; color: #f59e0b; font-size: 1.2rem;"><?php echo $total_income['total_count']; ?></td>
              <td style="font-weight: 700; color: #f59e0b; font-size: 1.1rem;">Rp <?php echo number_format($total_income['total_income'], 0, ',', '.'); ?></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <?php else: ?>
      <div class="text-center py-4">
        <i class="fas fa-inbox" style="font-size: 3rem; color: #71717a; margin-bottom: 1rem;"></i>
        <p style="color: #71717a;">Belum ada data history. Data akan muncul saat Anda menambahkan produk.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Edit History Modal -->
  <div class="modal fade" id="editHistoryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="border-bottom: 1px solid rgba(139, 92, 246, 0.2);">
          <h5 class="modal-title" style="color: #ffffff;">
            <i class="fas fa-edit mr-2" style="color: #8b5cf6;"></i>Edit Data History
          </h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color: #71717a;">×</span>
          </button>
        </div>
        <form action="<?php echo site_url('dashboard/update_history'); ?>" method="post">
          <div class="modal-body">
            <input type="hidden" name="history_id" id="edit_history_id">
            
            <div style="background: rgba(139, 92, 246, 0.1); border-radius: 12px; padding: 1rem; margin-bottom: 1rem;">
              <div style="color: #a78bfa; font-weight: 600;">
                <span id="editLabel"></span>
              </div>
            </div>
            
            <div class="form-group">
              <label style="color: #a1a1aa;">Jumlah Data</label>
              <input type="number" name="count" id="edit_count" class="form-control" min="0" required style="font-size: 1.5rem; text-align: center; font-weight: 700;">
            </div>
            
            <div style="background: rgba(34, 197, 94, 0.1); border-radius: 8px; padding: 1rem; text-align: center;">
              <small style="color: #71717a;">Penghasilan:</small>
              <div style="color: #22c55e; font-size: 1.5rem; font-weight: 700;">Rp <span id="edit_income_preview">0</span></div>
            </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid rgba(139, 92, 246, 0.2);">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">
              <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  <script>
    // Handle edit history button click
    document.querySelectorAll('.edit-history-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var id = this.getAttribute('data-id');
        var count = this.getAttribute('data-count');
        var month = this.getAttribute('data-month');
        var type = this.getAttribute('data-type');
        
        document.getElementById('edit_history_id').value = id;
        document.getElementById('edit_count').value = count;
        document.getElementById('editLabel').textContent = type + ' - ' + month;
        document.getElementById('edit_income_preview').textContent = (count * 5000).toLocaleString('id-ID');
      });
    });
    
    // Update income preview when count changes
    document.getElementById('edit_count').addEventListener('input', function() {
      var count = parseInt(this.value) || 0;
      document.getElementById('edit_income_preview').textContent = (count * 5000).toLocaleString('id-ID');
    });
  </script>

</div>
<!-- /.container-fluid -->

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Monthly Chart
const ctx = document.getElementById('monthlyChart').getContext('2d');
const monthlyData = <?php echo json_encode($monthly_stats); ?>;

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: monthlyData.map(d => d.month),
    datasets: [
      {
        label: 'ZTE',
        data: monthlyData.map(d => d.zte),
        backgroundColor: 'rgba(139, 92, 246, 0.8)',
        borderColor: 'rgba(139, 92, 246, 1)',
        borderWidth: 1,
        borderRadius: 4
      },
      {
        label: 'Huawei',
        data: monthlyData.map(d => d.huawei),
        backgroundColor: 'rgba(245, 158, 11, 0.8)',
        borderColor: 'rgba(245, 158, 11, 1)',
        borderWidth: 1,
        borderRadius: 4
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    plugins: {
      legend: {
        position: 'top',
        labels: {
          color: '#a1a1aa',
          font: { family: 'Inter' }
        }
      }
    },
    scales: {
      x: {
        grid: { color: 'rgba(139, 92, 246, 0.1)' },
        ticks: { color: '#71717a' }
      },
      y: {
        beginAtZero: true,
        grid: { color: 'rgba(139, 92, 246, 0.1)' },
        ticks: { color: '#71717a' }
      }
    }
  }
});
</script>
