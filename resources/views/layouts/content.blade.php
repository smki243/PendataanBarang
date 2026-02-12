{{-- CONTENT --}}
<main class="app-main">
  <div class="app-content">
    <div class="container-fluid">

      {{-- ===== CARD COUNT ===== --}}
      {{-- SATU ROW UNTUK 4 CARD --}}
      <div class="row">
        {{-- CARD 1: KATEGORI --}}
        <div class="col-lg-3 col-6 mb-3">
          <div class="small-box text-bg-primary">
            <div class="inner">
              <h3>{{ $jumlahKategori ?? 0 }}</h3>
              <p>Data Kategori</p>
            </div>
            <i class="small-box-icon bi bi-tags"></i>
            <a href="/kategoris" class="small-box-footer link-light">
              Lihat Data <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>

        {{-- CARD 2: BARANG --}}
        <div class="col-lg-3 col-6 mb-3">
          <div class="small-box text-bg-success">
            <div class="inner">
              <h3>{{ $jumlahBarang ?? 0 }}</h3>
              <p>Data Barang</p>
            </div>
            <i class="small-box-icon bi bi-box-seam"></i>
            <a href="/barangs" class="small-box-footer link-light">
              Lihat Data <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>

        {{-- CARD 3: SUPPLIER --}}
        <div class="col-lg-3 col-6 mb-3">
          <div class="small-box text-bg-warning">
            <div class="inner">
              <h3>{{ $jumlahSupplier ?? 0 }}</h3>
              <p>Data Supplier</p>
            </div>
            <i class="small-box-icon bi bi-truck"></i>
            <a href="/suppliers" class="small-box-footer link-light">
              Lihat Data <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>

        {{-- CARD 4: STOK --}}
        <div class="col-lg-3 col-6 mb-3">
          <div class="small-box text-bg-danger">
            <div class="inner">
              <h3>{{ $jumlahStokLog ?? 0 }}</h3>
              <p>Data Stok</p>
            </div>
            <i class="small-box-icon bi bi-boxes"></i>
            <a href="/stok_logs" class="small-box-footer link-light">
              Lihat Data <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>
      </div>
      {{-- END ROW --}}

      {{-- ===== CHART ===== --}}
      <div class="row mt-4">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Grafik Jumlah Barang per Kategori</h3>
            </div>
            <div class="card-body">
              <canvas id="barangChart" height="120"></canvas>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

{{-- PUSH SCRIPT UNTUK CHART --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('barangChart');
    
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels ?? []) !!},
                datasets: [{
                    label: 'Jumlah Barang',
                    data: {!! json_encode($data ?? []) !!},
                    backgroundColor: '#0d6efd'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
});
</script>
@endpush