<!-- Begin Page Content -->
<div class="container-fluid">
  
  <!-- Page Header -->
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
      <h1 class="h3 mb-0" style="color: #ffffff; font-weight: 700;">ZTE Product Data</h1>
      <p style="color: #71717a; margin: 0;">Manage your ZTE product inventory</p>
    </div>
    <div>
      <a href="" class="btn btn-success mr-2" data-toggle="modal" data-target="#tambah">
        <i class="fas fa-plus mr-2"></i>Add New
      </a>
      <a href="<?php echo site_url('apps/formatter'); ?>" class="btn btn-info mr-2">
        <i class="fas fa-magic mr-2"></i>Formatter
      </a>
      <a href="<?= site_url('apps/clear_all') ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete all ZTE data?')">
        <i class="fas fa-trash mr-2"></i>Clear All
      </a>
    </div>
  </div>

  <!-- Flash Messages -->
  <?php if($this->session->flashdata('alert')): ?>
    <?php echo $this->session->flashdata('alert'); ?>
  <?php endif; ?>
  <?php if($this->session->flashdata('success')): ?>
    <?php echo $this->session->flashdata('success'); ?>
  <?php endif; ?>

  <!-- Stats Cards Row -->
  <div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #8b5cf6, #a855f7); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
              <i class="fas fa-database" style="color: white; font-size: 1.25rem;"></i>
            </div>
            <div>
              <div style="color: #71717a; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">Total Products</div>
              <div style="color: #ffffff; font-size: 1.5rem; font-weight: 700;"><?php echo count($result); ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Create Document Section -->
  <div class="card mb-4">
    <div class="card-body">
      <h6 style="color: #ffffff; font-weight: 600; margin-bottom: 1rem;">
        <i class="fas fa-file-pdf mr-2" style="color: #8b5cf6;"></i>Generate Report
      </h6>
      <div class="row align-items-end">
        <div class="col-md-4">
          <label style="color: #a1a1aa; font-size: 0.85rem;">Document Name (PDF)</label>
          <input type="text" id="dokumen_label" class="form-control" placeholder="e.g., Report_January_2024">
        </div>
        <div class="col-md-4">
          <button type="button" class="btn btn-secondary mr-2" data-toggle="modal" data-target="#previewModal">
            <i class="fas fa-eye mr-2"></i>Preview
          </button>
          <button id="btn-create-dokumen" class="btn btn-primary">
            <i class="fas fa-file-download mr-2"></i>Generate PDF
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Preview Modal -->
  <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; height: 90vh;">
      <div class="modal-content" style="height: 90vh;">
        <div class="modal-header" style="border-bottom: 1px solid rgba(139, 92, 246, 0.2);">
          <h5 class="modal-title" style="color: #ffffff;">
            <i class="fas fa-file-pdf mr-2" style="color: #8b5cf6;"></i>Preview Laporan ZTE
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" style="color: #71717a;">&times;</span>
          </button>
        </div>
        <div class="modal-body p-0" style="height: calc(90vh - 120px);">
          <iframe src="<?php echo site_url('apps/laporan_preview'); ?>" style="width: 100%; height: 100%; border: none;"></iframe>
        </div>
        <div class="modal-footer" style="border-top: 1px solid rgba(139, 92, 246, 0.2);">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" id="btn-download-from-preview">
            <i class="fas fa-file-download mr-2"></i>Download PDF
          </button>
        </div>
      </div>
    </div>
  </div>
  
  <script>
    document.getElementById('btn-create-dokumen').addEventListener('click', function(e) {
      e.preventDefault();
      var label = document.getElementById('dokumen_label').value;
      if(label.trim() === '') {
        label = 'Laporan_ZTE_<?php echo date("d-m-Y"); ?>';
      }
      window.location.href = '<?php echo site_url("apps/laporan") ?>?filename=' + encodeURIComponent(label);
    });

    document.getElementById('btn-download-from-preview').addEventListener('click', function(e) {
      e.preventDefault();
      var label = document.getElementById('dokumen_label').value;
      if(label.trim() === '') {
        label = 'Laporan_ZTE_<?php echo date("d-m-Y"); ?>';
      }
      window.location.href = '<?php echo site_url("apps/laporan") ?>?filename=' + encodeURIComponent(label);
      $('#previewModal').modal('hide');
    });
  </script>

  <!-- Data Table Card -->
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="m-0" style="color: #ffffff; font-weight: 600;">
        <i class="fas fa-table mr-2" style="color: #8b5cf6;"></i>Product List
      </h6>
      <span style="background: rgba(139, 92, 246, 0.2); color: #a78bfa; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500;">
        <?php echo count($result); ?> items
      </span>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" cellspacing="0">
          <thead>
            <tr>
              <th style="width: 50px;">No</th>
              <th>Product</th>
              <th>Model</th>
              <th>EN</th>
              <th>GPON SN</th>
              <th>MAC</th>
              <th style="width: 100px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php  
              $no = 1;
              foreach ($result as $row) :
            ?>
            <tr>
              <td style="text-align: center; font-weight: 500;"><?php echo $no++; ?></td>
              <td>
                <span style="background: rgba(139, 92, 246, 0.15); color: #a78bfa; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.8rem;">
                  <?php echo $row->product; ?>
                </span>
              </td>
              <td style="font-weight: 500;"><?php echo $row->model; ?></td>
              <td><code style="background: rgba(139, 92, 246, 0.1); color: #c084fc; padding: 0.25rem 0.5rem; border-radius: 4px;"><?php echo $row->en; ?></code></td>
              <td><code style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 0.25rem 0.5rem; border-radius: 4px;"><?php echo $row->sn; ?></code></td>
              <td><code style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 0.25rem 0.5rem; border-radius: 4px;"><?php echo $row->mac; ?></code></td>
              <td style="text-align: center;">
                <a href="" data-toggle="modal" data-target="#edit<?php echo $row->id; ?>" class="btn btn-sm btn-primary" style="padding: 0.4rem 0.6rem;">
                  <i class="fa fa-edit"></i>
                </a>
                <a href="" data-toggle="modal" data-target="#hapus<?php echo $row->id; ?>" class="btn btn-sm btn-danger" style="padding: 0.4rem 0.6rem;">
                  <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="edit<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">
                      <i class="fas fa-edit mr-2" style="color: #8b5cf6;"></i>Edit Data
                    </h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true" style="color: #71717a;">×</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <form action="<?php echo site_url('/apps/ubah/'.$row->id); ?>" method="post">
                      <div class="form-group">
                        <label>Product</label>
                        <input type="text" name="product" required="" value="<?php echo $row->product; ?>" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>Model</label>
                        <input type="text" name="model" required="" value="<?php echo $row->model; ?>" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>EN</label>
                        <input type="text" name="en" required="" value="<?php echo $row->en; ?>" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>GPON SN</label>
                        <input type="text" name="sn" required="" value="<?php echo $row->sn; ?>" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>MAC</label>
                        <input type="text" name="mac" required="" value="<?php echo $row->mac; ?>" class="form-control">
                      </div>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <!-- Delete Modal -->
            <div class="modal fade" id="hapus<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">
                      <i class="fas fa-exclamation-triangle mr-2" style="color: #ef4444;"></i>Delete Data
                    </h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true" style="color: #71717a;">×</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <p style="margin: 0;">Are you sure you want to delete this data?</p>
                    <div style="background: rgba(239, 68, 68, 0.1); border-radius: 8px; padding: 1rem; margin-top: 1rem;">
                      <small style="color: #71717a;">Product:</small> <strong><?php echo $row->product; ?></strong><br>
                      <small style="color: #71717a;">SN:</small> <code><?php echo $row->sn; ?></code>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a href="<?php echo site_url('/apps/hapus/'.$row->id); ?>" class="btn btn-danger">
                      <i class="fas fa-trash mr-2"></i>Delete
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
<!-- /.container-fluid -->

<!-- Add New Modal -->
<div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-plus-circle mr-2" style="color: #22c55e;"></i>Add New Data
        </h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color: #71717a;">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?php echo site_url('/apps/tambah'); ?>" method="post">
          <div class="form-group">
            <label>Product</label>
            <input type="text" name="product" required="" class="form-control" placeholder="Enter product name">
          </div>
          <div class="form-group">
            <label>Model</label>
            <input type="text" name="model" required="" class="form-control" placeholder="Enter model">
          </div>
          <div class="form-group">
            <label>EN</label>
            <input type="text" name="en" required="" class="form-control" placeholder="Enter EN code">
          </div>
          <div class="form-group">
            <label>GPON SN</label>
            <input type="text" name="sn" required="" class="form-control" placeholder="Enter GPON SN">
          </div>
          <div class="form-group">
            <label>MAC</label>
            <input type="text" name="mac" required="" class="form-control" placeholder="Enter MAC address">
          </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">
          <i class="fas fa-plus mr-2"></i>Add Data
        </button>
        </form>
      </div>
    </div>
  </div>
</div>