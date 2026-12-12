<?php

use Yserf\Core\App;
use Yserf\Core\View;

$app = App::get();
$d = $moduleData;
$s = $activeSection;
$canApprove = !empty($d['canApprove']);
$mediaList = $d['media'] ?? [];
$posts = $d['posts'] ?? [];
$sections = $d['sections'] ?? [];
$pages = $d['pages'] ?? [];
$navItems = $d['nav_items'] ?? [];
$settings = $d['settings'] ?? [];
$revisions = $d['revisions'] ?? [];

$activeTab = match ($s) {
    'pages' => 'builder',
    'menus' => 'menus',
    'banners', 'media' => 'media',
    'policies', 'seo' => 'seo',
    default => 'posts',
};
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-<?= View::e($flash['type']) ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
    <?= View::e($flash['text']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<!-- CMS Studio Navigation Bar -->
<div class="yserf-card p-3 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex flex-wrap gap-1.5">
      <a href="<?= View::e($app->url('portal.php?module=cms&section=news')) ?>" class="btn btn-sm <?= $activeTab === 'posts' ? 'btn-yserf-primary' : 'btn-outline-secondary' ?>">
        <i class="bi bi-newspaper"></i> News, Gallery &amp; Notices
      </a>
      <a href="<?= View::e($app->url('portal.php?module=cms&section=pages')) ?>" class="btn btn-sm <?= $activeTab === 'builder' ? 'btn-yserf-primary' : 'btn-outline-secondary' ?>">
        <i class="bi bi-layout-wtf"></i> Landing Page Builder (13 Sections)
      </a>
      <a href="<?= View::e($app->url('portal.php?module=cms&section=menus')) ?>" class="btn btn-sm <?= $activeTab === 'menus' ? 'btn-yserf-primary' : 'btn-outline-secondary' ?>">
        <i class="bi bi-list-nested"></i> Sidebar &amp; Menus
      </a>
      <a href="<?= View::e($app->url('portal.php?module=cms&section=media')) ?>" class="btn btn-sm <?= $activeTab === 'media' ? 'btn-yserf-primary' : 'btn-outline-secondary' ?>">
        <i class="bi bi-images"></i> Media Library (<?= count($mediaList) ?>)
      </a>
      <a href="<?= View::e($app->url('portal.php?module=cms&section=policies')) ?>" class="btn btn-sm <?= $activeTab === 'seo' ? 'btn-yserf-primary' : 'btn-outline-secondary' ?>">
        <i class="bi bi-sliders"></i> Pages, Branding &amp; SEO
      </a>
    </div>
    <a href="<?= View::e($app->url('index.php?preview=1')) ?>" target="_blank" class="btn btn-sm btn-yserf-gold">
      <i class="bi bi-eye"></i> Preview Live Site
    </a>
  </div>
</div>

<?php if ($activeTab === 'posts'): ?>
  <div class="row g-4">
    <!-- Create / Edit Post Form -->
    <div class="col-lg-5">
      <div class="yserf-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold text-yserf-navy mb-0" id="cmsPostFormHeading">Create News / Gallery / Notice</h5>
          <button type="button" class="btn btn-sm btn-light border" onclick="resetPostForm()">Reset</button>
        </div>
        <form method="post" class="d-grid gap-2.5" id="cmsPostForm">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_cms_post">
          <input type="hidden" name="post_id" id="cms-post-id" value="0">

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-bold">Content Type</label>
              <select name="post_type" id="cms-post-type" class="form-select form-select-sm">
                <option value="news" <?= $s === 'news' ? 'selected' : '' ?>>News</option>
                <option value="gallery" <?= $s === 'gallery' ? 'selected' : '' ?>>Gallery Image</option>
                <option value="announcement" <?= $s === 'announcements' ? 'selected' : '' ?>>Announcement</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-bold">Workflow Status</label>
              <select name="status" id="cms-post-status" class="form-select form-select-sm">
                <option value="draft">Draft</option>
                <option value="pending_review">Submit for Review</option>
                <?php if ($canApprove): ?>
                  <option value="approved">Approved</option>
                  <option value="published" selected>Published</option>
                  <option value="archived">Archived</option>
                <?php endif; ?>
              </select>
            </div>
          </div>

          <div><label class="form-label small fw-bold">Title (English) *</label><input type="text" name="title_en" id="cms-title-en" class="form-control form-control-sm" required></div>
          <div><label class="form-label small fw-bold">Title (Hindi / हिन्दी)</label><input type="text" name="title_hi" id="cms-title-hi" class="form-control form-control-sm"></div>

          <div class="row g-2">
            <div class="col-6"><label class="form-label small fw-bold">Summary (English)</label><textarea name="summary_en" id="cms-sum-en" rows="2" class="form-control form-control-sm"></textarea></div>
            <div class="col-6"><label class="form-label small fw-bold">Summary (Hindi)</label><textarea name="summary_hi" id="cms-sum-hi" rows="2" class="form-control form-control-sm"></textarea></div>
          </div>

          <div>
            <label class="form-label small fw-bold">Featured Image (From Media Library)</label>
            <select name="image_path" id="cms-image-path" class="form-select form-select-sm">
              <option value="">-- No Featured Image --</option>
              <?php foreach ($mediaList as $m): ?>
                <option value="<?= View::e($m['file_path']) ?>"><?= View::e('[' . $m['category'] . '] ' . $m['title_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row g-2">
            <div class="col-6"><label class="form-label small fw-bold">Category</label><input type="text" name="category" id="cms-category" class="form-control form-control-sm" value="Admissions"></div>
            <div class="col-6"><label class="form-label small fw-bold">Author</label><input type="text" name="author_name" id="cms-author" class="form-control form-control-sm" value="<?= View::e($user['name']) ?>"></div>
          </div>

          <div class="row g-2">
            <div class="col-4"><label class="form-label small fw-bold">Publish Date</label><input type="date" name="published_at" id="cms-pub-date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
            <div class="col-4"><label class="form-label small fw-bold">Schedule Start</label><input type="date" name="starts_at" id="cms-start" class="form-control form-control-sm"></div>
            <div class="col-4"><label class="form-label small fw-bold">Schedule End</label><input type="date" name="ends_at" id="cms-end" class="form-control form-control-sm"></div>
          </div>

          <details class="border rounded-3 p-2 bg-light small">
            <summary class="fw-bold text-yserf-navy cursor-pointer">SEO Metadata (Optional)</summary>
            <div class="d-grid gap-2 mt-2">
              <input type="text" name="seo_title" id="cms-seo-title" class="form-control form-control-sm" placeholder="SEO Title">
              <input type="text" name="seo_description" id="cms-seo-desc" class="form-control form-control-sm" placeholder="Meta Description">
              <input type="text" name="seo_keywords" id="cms-seo-kw" class="form-control form-control-sm" placeholder="Meta Keywords">
            </div>
          </details>

          <button type="submit" class="btn btn-yserf-primary btn-sm mt-1">Save Content</button>
        </form>
      </div>
    </div>

    <!-- Posts Filter & Table -->
    <div class="col-lg-7">
      <div class="yserf-card p-4">
        <form method="get" class="row g-2 align-items-end mb-3">
          <input type="hidden" name="module" value="cms">
          <input type="hidden" name="section" value="<?= View::e($s) ?>">
          <div class="col-sm-3">
            <select name="type" class="form-select form-select-sm">
              <option value="ALL">All Types</option>
              <option value="news" <?= ($d['filterType'] ?? '') === 'news' ? 'selected' : '' ?>>News</option>
              <option value="gallery" <?= ($d['filterType'] ?? '') === 'gallery' ? 'selected' : '' ?>>Gallery</option>
              <option value="announcement" <?= ($d['filterType'] ?? '') === 'announcement' ? 'selected' : '' ?>>Announcement</option>
            </select>
          </div>
          <div class="col-sm-3">
            <select name="status" class="form-select form-select-sm">
              <option value="ALL">All Statuses</option>
              <?php foreach (['draft', 'pending_review', 'approved', 'published', 'rejected', 'archived'] as $st): ?>
                <option value="<?= $st ?>" <?= ($d['filterStatus'] ?? '') === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-sm-4"><input type="search" name="q" value="<?= View::e($d['searchQ'] ?? '') ?>" class="form-control form-control-sm" placeholder="Search title or category..."></div>
          <div class="col-sm-2"><button type="submit" class="btn btn-sm btn-outline-primary w-100">Filter</button></div>
        </form>

        <div class="table-responsive">
          <table class="table table-sm align-middle small yserf-datatable">
            <thead class="table-light"><tr><th>Type</th><th>Title (EN / HI)</th><th>Date</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
              <?php foreach ($posts as $p): ?>
                <tr>
                  <td class="text-uppercase fw-bold"><?= View::e($p['post_type']) ?></td>
                  <td>
                    <div class="fw-semibold"><?= View::e($p['title_en']) ?></div>
                    <div class="text-muted" style="font-size:0.74rem;"><?= View::e($p['title_hi']) ?></div>
                  </td>
                  <td><?= View::e($p['published_at']) ?></td>
                  <td><?php View::partial('components/status-badge', ['status' => $p['status']]); ?></td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='editCmsPost(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                      <?php if ($canApprove && $p['status'] !== 'published'): ?>
                        <form method="post" class="d-inline">
                          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                          <input type="hidden" name="op" value="transition_post">
                          <input type="hidden" name="post_id" value="<?= (int) $p['id'] ?>">
                          <input type="hidden" name="new_status" value="published">
                          <button type="submit" class="btn btn-sm btn-success py-0 px-2">Publish</button>
                        </form>
                      <?php elseif ($p['status'] === 'published'): ?>
                        <form method="post" class="d-inline">
                          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                          <input type="hidden" name="op" value="transition_post">
                          <input type="hidden" name="post_id" value="<?= (int) $p['id'] ?>">
                          <input type="hidden" name="new_status" value="draft">
                          <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2">Unpublish</button>
                        </form>
                      <?php endif; ?>
                      <form method="post" class="d-inline" onsubmit="return confirm('Delete this post?');">
                        <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                        <input type="hidden" name="op" value="delete_cms_post">
                        <input type="hidden" name="post_id" value="<?= (int) $p['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($activeTab === 'builder'): ?>
  <div class="yserf-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h5 class="fw-bold text-yserf-navy mb-0">Dynamic Landing Page Builder (Home Sections)</h5>
        <small class="text-muted">Edit section headings, English &amp; Hindi copy, images, CTAs, visibility, and display order without touching code.</small>
      </div>
      <a href="<?= View::e($app->url('index.php?preview=1')) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Open Preview</a>
    </div>

    <div class="accordion" id="landingBuilderAccordion">
      <?php foreach ($sections as $idx => $sec): ?>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> py-2.5" type="button" data-bs-toggle="collapse" data-bs-target="#secCollapse<?= (int) $sec['id'] ?>">
              <span class="badge bg-yserf-navy text-yserf-gold me-2">#<?= (int) $sec['sort_order'] ?></span>
              <strong class="me-2"><?= View::e(strtoupper($sec['section_key'])) ?></strong>
              <span class="text-muted small text-truncate me-2"><?= View::e($sec['title_en']) ?></span>
              <span class="ms-auto badge <?= !empty($sec['is_visible']) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>"><?= !empty($sec['is_visible']) ? 'Visible' : 'Hidden' ?></span>
            </button>
          </h2>
          <div id="secCollapse<?= (int) $sec['id'] ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#landingBuilderAccordion">
            <div class="accordion-body">
              <form method="post" class="row g-2.5 small">
                <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                <input type="hidden" name="op" value="save_page_section">
                <input type="hidden" name="section_id" value="<?= (int) $sec['id'] ?>">

                <div class="col-sm-3"><label class="form-label fw-bold">Order</label><input type="number" name="sort_order" min="1" value="<?= (int) $sec['sort_order'] ?>" class="form-control form-control-sm"></div>
                <div class="col-sm-3"><label class="form-label fw-bold">Status</label><select name="status" class="form-select form-select-sm"><option value="published" <?= $sec['status'] === 'published' ? 'selected' : '' ?>>Published</option><option value="draft" <?= $sec['status'] === 'draft' ? 'selected' : '' ?>>Draft</option></select></div>
                <div class="col-sm-3">
                  <label class="form-label fw-bold">Section Image</label>
                  <select name="image_path" class="form-select form-select-sm">
                    <option value="">-- Default --</option>
                    <?php foreach ($mediaList as $m): ?>
                      <option value="<?= View::e($m['file_path']) ?>" <?= $sec['image_path'] === $m['file_path'] ? 'selected' : '' ?>><?= View::e($m['title_en']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-sm-3 d-flex align-items-end">
                  <div class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" name="is_visible" value="1" id="vis<?= (int) $sec['id'] ?>" <?= !empty($sec['is_visible']) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-bold" for="vis<?= (int) $sec['id'] ?>">Visible on Home</label>
                  </div>
                </div>

                <div class="col-md-6"><label class="form-label fw-bold">Badge (EN)</label><input type="text" name="badge_en" value="<?= View::e($sec['badge_en']) ?>" class="form-control form-control-sm"></div>
                <div class="col-md-6"><label class="form-label fw-bold">Badge (HI)</label><input type="text" name="badge_hi" value="<?= View::e($sec['badge_hi']) ?>" class="form-control form-control-sm"></div>

                <div class="col-md-6"><label class="form-label fw-bold">Title (EN) *</label><input type="text" name="title_en" value="<?= View::e($sec['title_en']) ?>" class="form-control form-control-sm" required></div>
                <div class="col-md-6"><label class="form-label fw-bold">Title (HI)</label><input type="text" name="title_hi" value="<?= View::e($sec['title_hi']) ?>" class="form-control form-control-sm"></div>

                <div class="col-md-6"><label class="form-label fw-bold">Subtitle (EN)</label><input type="text" name="subtitle_en" value="<?= View::e($sec['subtitle_en']) ?>" class="form-control form-control-sm"></div>
                <div class="col-md-6"><label class="form-label fw-bold">Subtitle (HI)</label><input type="text" name="subtitle_hi" value="<?= View::e($sec['subtitle_hi']) ?>" class="form-control form-control-sm"></div>

                <div class="col-md-6"><label class="form-label fw-bold">Description / Body (EN)</label><textarea name="body_en" rows="2" class="form-control form-control-sm"><?= View::e($sec['body_en']) ?></textarea></div>
                <div class="col-md-6"><label class="form-label fw-bold">Description / Body (HI)</label><textarea name="body_hi" rows="2" class="form-control form-control-sm"><?= View::e($sec['body_hi']) ?></textarea></div>

                <div class="col-md-4"><label class="form-label fw-bold">Primary CTA (EN)</label><input type="text" name="cta_primary_text_en" value="<?= View::e($sec['cta_primary_text_en']) ?>" class="form-control form-control-sm"></div>
                <div class="col-md-4"><label class="form-label fw-bold">Primary CTA (HI)</label><input type="text" name="cta_primary_text_hi" value="<?= View::e($sec['cta_primary_text_hi']) ?>" class="form-control form-control-sm"></div>
                <div class="col-md-4"><label class="form-label fw-bold">Primary URL</label><input type="text" name="cta_primary_url" value="<?= View::e($sec['cta_primary_url']) ?>" class="form-control form-control-sm"></div>

                <div class="col-md-4"><label class="form-label fw-bold">Secondary CTA (EN)</label><input type="text" name="cta_secondary_text_en" value="<?= View::e($sec['cta_secondary_text_en']) ?>" class="form-control form-control-sm"></div>
                <div class="col-md-4"><label class="form-label fw-bold">Secondary CTA (HI)</label><input type="text" name="cta_secondary_text_hi" value="<?= View::e($sec['cta_secondary_text_hi']) ?>" class="form-control form-control-sm"></div>
                <div class="col-md-4"><label class="form-label fw-bold">Secondary URL</label><input type="text" name="cta_secondary_url" value="<?= View::e($sec['cta_secondary_url']) ?>" class="form-control form-control-sm"></div>

                <div class="col-12"><button type="submit" class="btn btn-yserf-primary btn-sm">Save Section Changes</button></div>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

<?php elseif ($activeTab === 'menus'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-2">Add / Edit Public Sidebar Item</h5>
        <p class="small text-muted mb-3">Manage left-sidebar groups and submenu items. Donate Now and Portal Login remain fixed in the top header.</p>
        <form method="post" class="d-grid gap-2.5" id="cmsNavForm">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_nav_item">
          <input type="hidden" name="nav_id" id="nav-id" value="0">

          <div>
            <label class="form-label small fw-bold">Parent Group (Leave blank for Group Header)</label>
            <select name="parent_id" id="nav-parent" class="form-select form-select-sm">
              <option value="">-- Top-Level Sidebar Group --</option>
              <?php foreach ($navItems as $ni): if ($ni['parent_id'] === null): ?>
                <option value="<?= (int) $ni['id'] ?>"><?= View::e($ni['label_en']) ?></option>
              <?php endif; endforeach; ?>
            </select>
          </div>
          <div><label class="form-label small fw-bold">Label (English) *</label><input type="text" name="label_en" id="nav-en" class="form-control form-control-sm" required></div>
          <div><label class="form-label small fw-bold">Label (Hindi)</label><input type="text" name="label_hi" id="nav-hi" class="form-control form-control-sm"></div>
          <div><label class="form-label small fw-bold">URL (Relative e.g. index.php?page=about)</label><input type="text" name="url" id="nav-url" class="form-control form-control-sm" placeholder="index.php?page=..."></div>
          <div class="row g-2">
            <div class="col-6"><label class="form-label small fw-bold">Bootstrap Icon</label><input type="text" name="icon" id="nav-icon" class="form-control form-control-sm" value="bi-link-45deg"></div>
            <div class="col-6"><label class="form-label small fw-bold">Sort Order</label><input type="number" name="sort_order" id="nav-order" class="form-control form-control-sm" value="10"></div>
          </div>
          <div class="d-flex gap-3 small">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="nav-active" value="1" checked><label class="form-check-label" for="nav-active">Visible</label></div>
            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_external" id="nav-ext" value="1"><label class="form-check-label" for="nav-ext">External Link</label></div>
          </div>
          <button type="submit" class="btn btn-yserf-primary btn-sm">Save Menu Item</button>
        </form>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Public Sidebar Navigation Tree</h5>
        <div class="table-responsive">
          <table class="table table-sm align-middle small yserf-datatable">
            <thead class="table-light"><tr><th>Group / Parent</th><th>Label (EN / HI)</th><th>URL</th><th>Order</th><th>Active</th><th class="text-end">Action</th></tr></thead>
            <tbody>
              <?php foreach ($navItems as $ni): ?>
                <tr>
                  <td><?= $ni['parent_id'] === null ? '<span class="badge bg-yserf-navy text-yserf-gold">GROUP</span>' : View::e($ni['parent_label']) ?></td>
                  <td><i class="bi <?= View::e($ni['icon']) ?> me-1"></i><strong><?= View::e($ni['label_en']) ?></strong><div class="text-muted" style="font-size:0.74rem;"><?= View::e($ni['label_hi']) ?></div></td>
                  <td class="font-monospace" style="font-size:0.74rem;"><?= View::e($ni['url'] ?: '-') ?></td>
                  <td><?= (int) $ni['sort_order'] ?></td>
                  <td><?php View::partial('components/status-badge', ['status' => $ni['is_active'] ? 'active' : 'archived']); ?></td>
                  <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='editNavItem(<?= json_encode($ni, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this menu item?');">
                      <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                      <input type="hidden" name="op" value="delete_nav_item">
                      <input type="hidden" name="nav_id" value="<?= (int) $ni['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($activeTab === 'media'): ?>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-2">Upload Image to Media Library</h5>
        <p class="small text-muted mb-3">Validated JPG, PNG, or WebP up to 4 MB. Stored safely under <code>public/assets/uploads/media/</code>.</p>
        <form method="post" enctype="multipart/form-data" class="d-grid gap-2.5">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="upload_media">
          <div><label class="form-label small fw-bold">Select Image File *</label><input type="file" name="media_file" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm" required></div>
          <div>
            <label class="form-label small fw-bold">Category</label>
            <select name="category" class="form-select form-select-sm">
              <option value="gallery">Gallery</option><option value="hero">Hero &amp; Banners</option>
              <option value="events">Events &amp; FDPs</option><option value="news">News</option>
              <option value="departments">Departments</option><option value="ngo">NGO Welfare</option>
              <option value="branding">Branding</option>
            </select>
          </div>
          <div><label class="form-label small fw-bold">Title (English) *</label><input type="text" name="title_en" class="form-control form-control-sm" required></div>
          <div><label class="form-label small fw-bold">Title (Hindi)</label><input type="text" name="title_hi" class="form-control form-control-sm"></div>
          <div><label class="form-label small fw-bold">Alt Text (English) *</label><input type="text" name="alt_text_en" class="form-control form-control-sm" required></div>
          <button type="submit" class="btn btn-yserf-primary btn-sm">Upload Securely</button>
        </form>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Media Assets (<?= count($mediaList) ?>)</h5>
        <div class="row g-3">
          <?php foreach ($mediaList as $m): ?>
            <div class="col-sm-6 col-md-4">
              <div class="border rounded-3 overflow-hidden bg-light h-100 d-flex flex-column">
                <img src="<?= View::e($app->url($m['file_path'])) ?>" alt="<?= View::e($m['alt_text_en']) ?>" class="w-100 object-fit-cover" style="height:120px;">
                <div class="p-2.5 small flex-grow-1 d-flex flex-column">
                  <div class="fw-bold text-dark text-truncate"><?= View::e($m['title_en']) ?></div>
                  <div class="text-muted text-truncate" style="font-size:0.72rem;"><?= View::e($m['category']) ?> &bull; <?= round(((int) $m['file_size']) / 1024) ?> KB</div>
                  <div class="mt-2 d-flex justify-content-between align-items-center">
                    <code class="text-truncate" style="max-width:120px;font-size:0.68rem;"><?= View::e($m['file_path']) ?></code>
                    <?php if (empty($m['is_system'])): ?>
                      <form method="post" onsubmit="return confirm('Delete this uploaded image?');">
                        <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
                        <input type="hidden" name="op" value="delete_media">
                        <input type="hidden" name="media_id" value="<?= (int) $m['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1.5"><i class="bi bi-trash"></i></button>
                      </form>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

<?php elseif ($activeTab === 'seo'): ?>
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">Site Branding, Motto, Contact &amp; Footer</h5>
        <form method="post" class="d-grid gap-2.5 small">
          <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
          <input type="hidden" name="op" value="save_org_settings">
          <div class="row g-2">
            <div class="col-6"><label class="form-label fw-bold">Brand Short</label><input type="text" name="brand_short" value="<?= View::e($settings['brand_short'] ?? 'YSERF') ?>" class="form-control form-control-sm"></div>
            <div class="col-6"><label class="form-label fw-bold">Estd. Label</label><input type="text" name="estd_year" value="<?= View::e($settings['estd_year'] ?? 'ESTD. 2026') ?>" class="form-control form-control-sm"></div>
          </div>
          <div>
            <label class="form-label fw-bold">Header &amp; Footer Logo</label>
            <select name="brand_logo_path" class="form-select form-select-sm">
              <?php foreach ($mediaList as $m): ?>
                <option value="<?= View::e($m['file_path']) ?>" <?= ($settings['brand_logo_path'] ?? '') === $m['file_path'] ? 'selected' : '' ?>><?= View::e($m['title_en'] . ' (' . $m['file_path'] . ')') ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div><label class="form-label fw-bold">Organisation Name (EN)</label><input type="text" name="org_name_en" value="<?= View::e($settings['org_name_en'] ?? '') ?>" class="form-control form-control-sm"></div>
          <div><label class="form-label fw-bold">Organisation Name (HI)</label><input type="text" name="org_name_hi" value="<?= View::e($settings['org_name_hi'] ?? '') ?>" class="form-control form-control-sm"></div>
          <div><label class="form-label fw-bold">Motto (EN)</label><input type="text" name="motto_en" value="<?= View::e($settings['motto_en'] ?? '') ?>" class="form-control form-control-sm"></div>
          <div><label class="form-label fw-bold">Motto (HI)</label><input type="text" name="motto_hi" value="<?= View::e($settings['motto_hi'] ?? '') ?>" class="form-control form-control-sm"></div>
          <div><label class="form-label fw-bold">Registered Office Address</label><input type="text" name="reg_office" value="<?= View::e($settings['reg_office'] ?? '') ?>" class="form-control form-control-sm"></div>
          <div class="row g-2">
            <div class="col-6"><label class="form-label fw-bold">Contact Email</label><input type="email" name="contact_email" value="<?= View::e($settings['contact_email'] ?? '') ?>" class="form-control form-control-sm"></div>
            <div class="col-6"><label class="form-label fw-bold">Contact Phone</label><input type="text" name="contact_phone" value="<?= View::e($settings['contact_phone'] ?? '') ?>" class="form-control form-control-sm"></div>
          </div>
          <div><label class="form-label fw-bold">Statutory Registry Notice</label><input type="text" name="statutory_status" value="<?= View::e($settings['statutory_status'] ?? 'TBC') ?>" class="form-control form-control-sm"></div>
          <div><label class="form-label fw-bold">Footer Summary (EN)</label><textarea name="footer_about_en" rows="2" class="form-control form-control-sm"><?= View::e($settings['footer_about_en'] ?? '') ?></textarea></div>
          <div><label class="form-label fw-bold">Footer Summary (HI)</label><textarea name="footer_about_hi" rows="2" class="form-control form-control-sm"><?= View::e($settings['footer_about_hi'] ?? '') ?></textarea></div>
          <div><label class="form-label fw-bold">Copyright Text</label><input type="text" name="copyright_text" value="<?= View::e($settings['copyright_text'] ?? '') ?>" class="form-control form-control-sm"></div>
          <button type="submit" class="btn btn-yserf-primary btn-sm mt-1">Save Site Settings</button>
        </form>
      </div>
    </div>

    <div class="col-lg-6 d-grid gap-4 align-content-start">
      <div class="yserf-card p-4">
        <h5 class="fw-bold text-yserf-navy mb-3">CMS Pages &amp; Dynamic SEO Metadata</h5>
        <?php foreach ($pages as $pg): ?>
          <form method="post" class="p-3 border rounded-3 bg-light mb-3 d-grid gap-2 small">
            <input type="hidden" name="csrfToken" value="<?= View::e($csrfToken) ?>">
            <input type="hidden" name="op" value="save_cms_page">
            <input type="hidden" name="page_id" value="<?= (int) $pg['id'] ?>">
            <div class="d-flex justify-content-between align-items-center">
              <strong class="text-yserf-navy text-uppercase">/<?= View::e($pg['slug']) ?></strong>
              <select name="status" class="form-select form-select-sm w-auto">
                <option value="published" <?= $pg['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= $pg['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
              </select>
            </div>
            <div class="row g-2">
              <div class="col-6"><input type="text" name="title_en" value="<?= View::e($pg['title_en']) ?>" class="form-control form-control-sm" placeholder="Title EN"></div>
              <div class="col-6"><input type="text" name="title_hi" value="<?= View::e($pg['title_hi']) ?>" class="form-control form-control-sm" placeholder="Title HI"></div>
            </div>
            <textarea name="body_en" rows="2" class="form-control form-control-sm" placeholder="Body EN"><?= View::e($pg['body_en']) ?></textarea>
            <textarea name="body_hi" rows="2" class="form-control form-control-sm" placeholder="Body HI"><?= View::e($pg['body_hi']) ?></textarea>
            <input type="text" name="seo_title" value="<?= View::e($pg['seo_title']) ?>" class="form-control form-control-sm" placeholder="SEO Title">
            <input type="text" name="seo_description" value="<?= View::e($pg['seo_description']) ?>" class="form-control form-control-sm" placeholder="SEO Meta Description">
            <div class="row g-2">
              <div class="col-6"><input type="text" name="meta_keywords" value="<?= View::e($pg['meta_keywords']) ?>" class="form-control form-control-sm" placeholder="Keywords"></div>
              <div class="col-6"><input type="text" name="canonical_url" value="<?= View::e($pg['canonical_url']) ?>" class="form-control form-control-sm" placeholder="Canonical URL"></div>
            </div>
            <input type="hidden" name="robots_index" value="<?= View::e($pg['robots_index'] ?: 'index,follow') ?>">
            <button type="submit" class="btn btn-sm btn-outline-primary align-self-start">Save Page &amp; SEO</button>
          </form>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<script>
  function resetPostForm() {
    document.getElementById('cmsPostFormHeading').textContent = 'Create News / Gallery / Notice';
    document.getElementById('cms-post-id').value = '0';
    document.getElementById('cmsPostForm')?.reset();
  }

  function editCmsPost(p) {
    document.getElementById('cmsPostFormHeading').textContent = 'Edit Post #' + p.id;
    document.getElementById('cms-post-id').value = p.id;
    document.getElementById('cms-post-type').value = p.post_type || 'news';
    document.getElementById('cms-title-en').value = p.title_en || '';
    document.getElementById('cms-title-hi').value = p.title_hi || '';
    document.getElementById('cms-sum-en').value = p.summary_en || '';
    document.getElementById('cms-sum-hi').value = p.summary_hi || '';
    document.getElementById('cms-image-path').value = p.image_path || '';
    document.getElementById('cms-category').value = p.category || '';
    document.getElementById('cms-author').value = p.author_name || '';
    document.getElementById('cms-pub-date').value = p.published_at || '';
    document.getElementById('cms-start').value = p.starts_at || '';
    document.getElementById('cms-end').value = p.ends_at || '';
    document.getElementById('cms-seo-title').value = p.seo_title || '';
    document.getElementById('cms-seo-desc').value = p.seo_description || '';
    document.getElementById('cms-seo-kw').value = p.seo_keywords || '';
    const stEl = document.getElementById('cms-post-status');
    if (stEl && p.status) stEl.value = p.status;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function editNavItem(ni) {
    document.getElementById('nav-id').value = ni.id;
    document.getElementById('nav-parent').value = ni.parent_id || '';
    document.getElementById('nav-en').value = ni.label_en || '';
    document.getElementById('nav-hi').value = ni.label_hi || '';
    document.getElementById('nav-url').value = ni.url || '';
    document.getElementById('nav-icon').value = ni.icon || 'bi-link-45deg';
    document.getElementById('nav-order').value = ni.sort_order || 10;
    document.getElementById('nav-active').checked = Number(ni.is_active) === 1;
    document.getElementById('nav-ext').checked = Number(ni.is_external) === 1;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
</script>
