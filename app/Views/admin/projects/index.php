<?= $this->extend('admin/layout/main_layout') ?>

<?= $this->section('title') ?>
    Kelola Projects
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Galeri Proyek Siswa</h1>
    
    <a href="<?= base_url('admin/projects/new') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Proyek Baru
    </a>
</div>

<!-- Pesan Flashdata -->
<?php if (session()->getFlashdata('message')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php elseif (session()->getFlashdata('error')) : ?>
     <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($projects) && is_array($projects)) : ?>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4"> {/* g-4 = gap */}
        <?php foreach ($projects as $project) : ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    
                     <div style="height: 200px; overflow: hidden; background-color: #f8f9fa;">
                        <img src="<?= base_url(esc($project['image_url'], 'attr')) ?>" 
                             class="card-img-top" 
                             alt="<?= esc($project['alt_text'] ?: $project['title'], 'attr') ?>"
                             style="width: 100%; height: 100%; object-fit: cover;" {/* Gambar mengisi container */}
                             onerror="this.onerror=null; this.src='https://placehold.co/600x400/eee/aaa?text=Error'; this.style.objectFit='contain';"> {/* Fallback jika error */}
                     </div>
                    
                    <div class="card-body py-2"> 
                        <?php if(!empty($project['title'])): ?>
                           
                            <h6 class="card-title text-truncate" title="<?= esc($project['title']) ?>"><?= esc($project['title']) ?></h6>
                        <?php endif; ?>
                        
                         <small class="text-muted d-block">Uploaded: <?= esc(date('d/m/y H:i', strtotime($project['created_at']))) ?></small>
                    </div>
                    <div class="card-footer bg-white border-0 text-end pt-0 pb-2"> 
                       
                        <a href="<?= base_url('admin/projects/edit/' . $project['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        
                      
                        <form action="<?= base_url('admin/projects/delete/' . $project['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus proyek ini? Gambarnya juga akan terhapus permanen.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE"> 
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else : ?>
   
    <div class="col-12">
        <div class="alert alert-secondary text-center"> 
             <i class="bi bi-images me-2"></i> Belum ada data proyek. Silakan tambahkan proyek baru melalui tombol di atas.
         </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

