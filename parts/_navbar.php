<?php
/**
 * Philia: navbar "Langit Para Titan"
 * Menu berbahasa Indonesia ditulis langsung (situs hanya berbahasa Indonesia).
 * Logika menu aktif, keranjang, dan dropdown anggota sama dengan template default.
 */

$main_menus = [
  'home' => ['text' => 'Beranda', 'url' => 'index.php'],
  'libinfo' => ['text' => 'Informasi', 'url' => 'index.php?p=libinfo'],
  'news' => ['text' => 'Berita', 'url' => 'index.php?p=news'],
  'help' => ['text' => 'Bantuan', 'url' => 'index.php?p=help'],
  'librarian' => ['text' => 'Pustakawan', 'url' => 'index.php?p=librarian'],
];
?>
<nav class="navbar navbar-expand-lg navbar-dark ph-nav" aria-label="Navigasi utama">
    <a class="navbar-brand ph-brand" href="index.php">
        <?php
        if (isset($sysconf['logo_image']) && $sysconf['logo_image'] != '' && $imagesDisk->isExists($path = 'default/' . $sysconf['logo_image'])) {
            echo '<img class="ph-brand-logo" alt="" src="' . SWB . 'lib/minigalnano/createthumb.php?filename=images/' . $path . '&width=350">';
        }
        ?>
        <span class="ph-brand-teks">
            <span class="ph-judul ph-brand-nama"><?php echo htmlspecialchars(mb_strtoupper($sysconf['library_name'])); ?></span>
            <?php if ($sysconf['template']['classic_library_subname']) : ?>
                <span class="ph-sub ph-brand-sub"><?php echo $sysconf['library_subname']; ?></span>
            <?php endif; ?>
        </span>
    </a>
    <button class="navbar-toggler ph-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ml-auto">
          <?php
          foreach ($main_menus as $key => $main_menu) {
            $active = '';
            if (isset($_GET['p'])) {
              if ($key === $_GET['p']) $active = 'active';
            } elseif ($key === 'home') {
              $active = 'active';
            }
            $current = $active ? ' aria-current="page"' : '';
            echo '<li class="nav-item ' . $active . '"><a class="nav-link" href="' . $main_menu['url'] . '"' . $current . '>' . $main_menu['text'] . '</a></li>';
          }

          $menu_member_active = isset($_GET['p']) && $_GET['p'] === 'member' ? 'active' : '';
          if ($is_login) {
            ?>
              <li class="nav-item <?= $menu_member_active; ?>">
                  <a class="nav-link" href="index.php?p=member&sec=title_basket" aria-label="Keranjang">
                      <i class="fas fa-shopping-basket" aria-hidden="true"></i>
                      <sup id="count-basket" class="badge ph-badge"><?php echo count($_SESSION['m_mark_biblio']); ?></sup>
                  </a>
              </li>
              <li class="nav-item dropdown <?= $menu_member_active; ?>">
                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                     aria-haspopup="true" aria-expanded="false">
                      <img class="ph-avatar" src="<?php echo $member_image_path; ?>" alt="">
                    <?php echo $_SESSION['m_name']; ?>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                      <a class="dropdown-item" href="index.php?p=member"><i class="fas fa-user-circle mr-3" aria-hidden="true"></i> Profil</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="index.php?p=member&sec=bookmark"><i class="fas fa-bookmark mr-3" aria-hidden="true"></i> Penanda</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="index.php?p=member&logout=1"><i class="fas fa-sign-out-alt mr-3" aria-hidden="true"></i> Keluar</a>
                  </div>
              </li>
          <?php } else { ?>
              <li class="nav-item <?= $menu_member_active; ?>">
                  <a class="nav-link" href="index.php?p=member">Area Anggota</a>
              </li>
          <?php } ?>
        </ul>
    </div>
</nav>
